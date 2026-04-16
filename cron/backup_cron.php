#!/usr/bin/env php
<?php
/**
 * Script de backup automático para ejecutar en cron
 * Ejecutar diariamente a las 2:00 AM
 */

require_once __DIR__ . '/../controllers/BackupController.php';

$backupController = new BackupController();
$result = $backupController->autoBackup();

// Registrar resultado
$logFile = __DIR__ . '/../backups/cron_log.txt';
$log = date('Y-m-d H:i:s') . " - " . ($result['success'] ? "SUCCESS" : "ERROR") . " - " . ($result['message'] ?? '') . "\n";
file_put_contents($logFile, $log, FILE_APPEND);

// Enviar email si hay error
if (!$result['success']) {
    $to = "admin@punto_venta.com";
    $subject = "Error en Backup Automático - Punto de Venta";
    $message = "Se produjo un error al realizar el backup automático:\n\n" . $result['message'];
    mail($to, $subject, $message);
}

echo $log;
?>