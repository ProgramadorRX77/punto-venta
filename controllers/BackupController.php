<?php

/**
 * Controlador de Backup
 * Archivo: controllers/BackupController.php
 */

require_once __DIR__ . '/../models/Backup.php';
require_once __DIR__ . '/../config/session.php';

class BackupController
{
    private $backup;

    public function __construct()
    {
        $this->backup = new Backup();
        SessionManager::init();

        // Solo administradores pueden gestionar backups
        if (!SessionManager::isAdmin()) {
            header('Location: /practicas/ferreteria/views/login/index.php');
            exit();
        }
    }

    /**
     * Crear backup manual
     */
    public function createManualBackup()
    {
        return $this->backup->createBackup('manual');
    }

    /**
     * Listar backups
     */
    public function listBackups()
    {
        return $this->backup->listBackups();
    }

    /**
     * Restaurar backup
     */
    public function restoreBackup($filename)
    {
        // Verificar que el archivo existe
        $backups = $this->backup->listBackups();
        $exists = false;

        foreach ($backups as $backup) {
            if ($backup['filename'] === $filename) {
                $exists = true;
                break;
            }
        }

        if (!$exists) {
            return ['success' => false, 'message' => 'Backup no encontrado'];
        }

        return $this->backup->restoreBackup($filename);
    }

    /**
     * Descargar backup
     */
    public function downloadBackup($filename)
    {
        return $this->backup->downloadBackup($filename);
    }

    /**
     * Eliminar backup
     */
    public function deleteBackup($filename)
    {
        return $this->backup->deleteBackup($filename);
    }

    /**
     * Programar backup automático (cron)
     */
    public function autoBackup()
    {
        return $this->backup->createBackup('auto');
    }
}

// Agregar al método createManualBackup()
public function createManualBackup() {
    $result = $this->backup->createBackup('manual');
    
    // Notificar resultado
    require_once __DIR__ . '/NotificationController.php';
    $notificationController = new NotificationController();
    $notificationController->notifyBackup($result);
    
    return $result;
}