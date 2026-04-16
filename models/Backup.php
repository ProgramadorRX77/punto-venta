<?php

/**
 * Modelo de Backup
 * Archivo: models/Backup.php
 */

class Backup
{
    private $backupPath;
    private $dbConfig;

    public function __construct()
    {
        $this->backupPath = __DIR__ . '/../backups/';

        // Configuración de la base de datos - AJUSTA SEGÚN TU CONFIGURACIÓN
        $this->dbConfig = [
            'host' => 'DESKTOP-6NB8SA5\\SQLEXPRESS',
            'database' => 'punto_venta_db',
            'username' => 'sa',
            'password' => '100440936'
        ];

        // Crear directorio de backups si no existe
        if (!file_exists($this->backupPath)) {
            mkdir($this->backupPath, 0777, true);
        }
    }

    /**
     * Obtener estadísticas de backups
     */
    public function getStats()
    {
        $backups = $this->listBackups();
        $totalSize = 0;
        $totalBackups = count($backups);

        foreach ($backups as $backup) {
            $totalSize += $backup['size_bytes'];
        }

        $diskFree = disk_free_space($this->backupPath);
        $diskTotal = disk_total_space($this->backupPath);

        return [
            'total_backups' => $totalBackups,
            'total_size' => $this->formatSize($totalSize),
            'last_backup' => !empty($backups) ? $backups[0]['date'] : 'Ninguno',
            'disk_free' => $diskFree !== false ? $this->formatSize($diskFree) : 'N/A',
            'disk_total' => $diskTotal !== false ? $this->formatSize($diskTotal) : 'N/A'
        ];
    }

    /**
     * Listar backups disponibles
     */
    public function listBackups()
    {
        $files = glob($this->backupPath . "*.bak");
        $backups = [];

        foreach ($files as $file) {
            $backups[] = [
                'filename' => basename($file),
                'path' => $file,
                'size' => $this->formatSize(filesize($file)),
                'size_bytes' => filesize($file),
                'date' => date('Y-m-d H:i:s', filemtime($file)),
                'timestamp' => filemtime($file),
                'type' => strpos($file, 'auto') !== false ? 'Automático' : 'Manual'
            ];
        }

        // Ordenar por fecha descendente
        usort($backups, function ($a, $b) {
            return $b['timestamp'] - $a['timestamp'];
        });

        return $backups;
    }

    /**
     * Crear backup de la base de datos
     */
    public function createBackup($type = 'manual')
    {
        try {
            $filename = $this->generateFilename($type);
            $filepath = $this->backupPath . $filename;

            // Conectar a la base de datos master
            $conn = new PDO(
                "sqlsrv:Server={$this->dbConfig['host']};Database=master",
                $this->dbConfig['username'],
                $this->dbConfig['password']
            );
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Comando de backup
            $backupCommand = "BACKUP DATABASE [{$this->dbConfig['database']}] 
                              TO DISK = '{$filepath}' 
                              WITH FORMAT, 
                              MEDIANAME = 'PuntoVentaBackup',
                              NAME = 'Backup de Punto de Venta'";

            $conn->exec($backupCommand);

            // Registrar backup
            $this->logBackup($filename, $type);

            // Limpiar backups antiguos
            $this->cleanOldBackups();

            return [
                'success' => true,
                'filename' => $filename,
                'path' => $filepath,
                'size' => $this->formatSize(filesize($filepath)),
                'date' => date('Y-m-d H:i:s'),
                'message' => 'Backup creado exitosamente'
            ];
        } catch (PDOException $e) {
            error_log("Error al crear backup: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al crear backup: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Restaurar backup
     */
    public function restoreBackup($filename)
    {
        $filepath = $this->backupPath . $filename;

        if (!file_exists($filepath)) {
            return ['success' => false, 'message' => 'Archivo de backup no encontrado'];
        }

        try {
            // Conectar a la base de datos master
            $conn = new PDO(
                "sqlsrv:Server={$this->dbConfig['host']};Database=master",
                $this->dbConfig['username'],
                $this->dbConfig['password']
            );
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // Restaurar backup
            $restoreCommand = "USE master;
                               ALTER DATABASE [{$this->dbConfig['database']}] SET SINGLE_USER WITH ROLLBACK IMMEDIATE;
                               RESTORE DATABASE [{$this->dbConfig['database']}] FROM DISK = '{$filepath}' WITH REPLACE;
                               ALTER DATABASE [{$this->dbConfig['database']}] SET MULTI_USER;";

            $conn->exec($restoreCommand);

            return [
                'success' => true,
                'message' => 'Base de datos restaurada exitosamente'
            ];
        } catch (PDOException $e) {
            error_log("Error al restaurar backup: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al restaurar backup: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Descargar backup
     */
    public function downloadBackup($filename)
    {
        $filepath = $this->backupPath . $filename;

        if (file_exists($filepath)) {
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="' . basename($filepath) . '"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($filepath));
            readfile($filepath);
            exit;
        }

        return false;
    }

    /**
     * Eliminar backup
     */
    public function deleteBackup($filename)
    {
        $filepath = $this->backupPath . $filename;

        if (file_exists($filepath)) {
            unlink($filepath);
            return ['success' => true, 'message' => 'Backup eliminado'];
        }

        return ['success' => false, 'message' => 'Backup no encontrado'];
    }

    /**
     * Generar nombre de archivo
     */
    private function generateFilename($type)
    {
        return "backup_{$type}_{$this->dbConfig['database']}_" . date('Y-m-d_H-i-s') . ".bak";
    }

    /**
     * Formatear tamaño de archivo
     */
    private function formatSize($bytes)
    {
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    /**
     * Registrar backup en log
     */
    private function logBackup($filename, $type)
    {
        $logFile = $this->backupPath . 'backup_log.txt';
        $log = date('Y-m-d H:i:s') . " | {$type} | {$filename}\n";
        file_put_contents($logFile, $log, FILE_APPEND);
    }

    /**
     * Limpiar backups antiguos (mantener últimos 30)
     */
    private function cleanOldBackups()
    {
        $files = glob($this->backupPath . "*.bak");
        if (count($files) > 30) {
            usort($files, function ($a, $b) {
                return filemtime($a) - filemtime($b);
            });

            $toDelete = array_slice($files, 0, count($files) - 30);
            foreach ($toDelete as $file) {
                unlink($file);
            }
        }
    }
}
