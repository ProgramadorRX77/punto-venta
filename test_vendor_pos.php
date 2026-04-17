<?php
session_start();
$_SESSION['user_id'] = 2; // ID de un usuario vendedor
$_SESSION['user_role'] = 'user';
$_SESSION['username'] = 'vendedor';
$_SESSION['full_name'] = 'Vendedor Prueba';

require_once 'config/database.php';
require_once 'controllers/CashController.php';

echo "<h1>Prueba de POS para Vendedor</h1>";

$cashController = new CashController();
$cashStatus = $cashController->getCashierStatus();

echo "<h2>Estado de caja:</h2>";
echo "<pre>";
print_r($cashStatus);
echo "</pre>";

echo "<h2>Sesión:</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";
