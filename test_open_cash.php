<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['user_role'] = 'admin';

require_once 'config/database.php';
require_once 'models/CashRegister.php';

echo "<h1>Prueba de Apertura de Caja</h1>";

$cash = new CashRegister();

// Verificar si hay caja abierta
$isOpen = $cash->hasOpenCashier();
echo "¿Hay caja abierta? " . ($isOpen ? "Sí" : "No") . "<br><br>";

if (!$isOpen) {
    echo "Abriendo caja...<br>";
    $result = $cash->open(1, 1000, "Prueba de apertura");
    echo "<pre>";
    print_r($result);
    echo "</pre>";
} else {
    echo "Ya hay una caja abierta. Cerrando caja primero...<br>";
    $openCashier = $cash->getOpenCashier();
    if ($openCashier) {
        $result = $cash->close($openCashier['id'], $openCashier['opening_amount'], "Cierre de prueba", 1);
        echo "<pre>";
        print_r($result);
        echo "</pre>";
    }
}
