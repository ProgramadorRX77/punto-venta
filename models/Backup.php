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
        $this->dbConfig = [
            'host' => 'DESKTOP-8589EN5',
            'database' => 'ferreteria_db',
            'username' => 'joan_inf',
            'password' => 'joan1234'
        ];

        // Crear directorio de backups si no existe
        if (!file_exists($this->backupPath)) {
            mkdir($this->backupPath, 0777, true);
        }
    }

    /**
     * Crear backup de la base de datos
     */
    public function createBackup($type = 'auto')
    {
        $filename = $this->generateFilename($type);
        $filepath = $this->backupPath . $filename;

        // Usar SQL Server Management Objects o comando nativo
        try {
            // Crear backup usando PDO
            $backupCommand = "BACKUP DATABASE [{$this->dbConfig['database']}] 
                              TO DISK = '{$filepath}' 
                              WITH FORMAT, 
                              MEDIANAME = 'FerreteriaBackup',
                              NAME = 'Backup Completa de Ferreteria'";

            // Conectar a la base de datos master
            $conn = new PDO(
                "sqlsrv:Server={$this->dbConfig['host']};Database=master",
                $this->dbConfig['username'],
                $this->dbConfig['password']
            );
            $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $stmt = $conn->prepare($backupCommand);
            $stmt->execute();

            // Registrar backup
            $this->logBackup($filename, $type);

            // Limpiar backups antiguos
            $this->cleanOldBackups();

            return [
                'success' => true,
                'filename' => $filename,
                'path' => $filepath,
                'size' => filesize($filepath),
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
     * Generar nombre de archivo
     */
    private function generateFilename($type)
    {
        return "backup_{$type}_{$this->dbConfig['database']}_" . date('Y-m-d_H-i-s') . ".bak";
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
                'size' => filesize($file),
                'date' => date('Y-m-d H:i:s', filemtime($file)),
                'type' => strpos($file, 'auto') !== false ? 'Automático' : 'Manual'
            ];
        }

        // Ordenar por fecha descendente
        usort($backups, function ($a, $b) {
            return strtotime($b['date']) - strtotime($a['date']);
        });

        return $backups;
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

            // Obtener estado actual de la base de datos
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
}
