#!/usr/bin/env php
<?php
/**
 * Script para verificar stock bajo y enviar alertas
 * Ejecutar cada hora o según necesidad
 */

require_once __DIR__ . '/../controllers/NotificationController.php';

$notificationController = new NotificationController();
$lowStockProducts = $notificationController->checkLowStock();

$logFile = __DIR__ . '/../logs/low_stock_check.txt';
$log = date('Y-m-d H:i:s') . " - Productos con stock bajo: " . count($lowStockProducts) . "\n";
file_put_contents($logFile, $log, FILE_APPEND);

echo $log;
?>