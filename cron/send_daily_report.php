#!/usr/bin/env php
<?php
/**
 * Script para enviar reporte diario
 * Ejecutar diariamente a las 8:00 PM
 */

require_once __DIR__ . '/../controllers/NotificationController.php';

$notificationController = new NotificationController();
$report = $notificationController->sendDailyReport();

$logFile = __DIR__ . '/../logs/daily_report.txt';
$log = date('Y-m-d H:i:s') . " - Reporte diario enviado\n";
file_put_contents($logFile, $log, FILE_APPEND);

echo $log;
?>