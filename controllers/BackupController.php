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
            header('Location: /practicas/punto-venta/views/login/index.php');
            exit();
        }
    }

    /**
     * Obtener lista de backups
     */
    public function getBackups()
    {
        return $this->backup->listBackups();
    }

    /**
     * Obtener estadísticas
     */
    public function getStats()
    {
        return $this->backup->getStats();
    }

    /**
     * Crear backup manual
     */
    public function createBackup()
    {
        return $this->backup->createBackup('manual');
    }

    /**
     * Restaurar backup
     */
    public function restoreBackup($filename)
    {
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
}
