<?php
require_once 'config/database.php';
require_once 'models/CashRegister.php';

echo "<h1>Prueba de Caja</h1>";

$cashRegister = new CashRegister();

// Verificar si hay caja abierta
$openCashier = $cashRegister->getOpenCashier();

echo "<h2>Estado de la caja:</h2>";
if ($openCashier) {
    echo "✅ Hay una caja abierta<br>";
    echo "<pre>";
    print_r($openCashier);
    echo "</pre>";
} else {
    echo "❌ No hay caja abierta<br>";
}

// Verificar ventas del día
$db = new Database();
$conn = $db->getConnection();

$query = "SELECT 
            SUM(CASE WHEN payment_method = 'cash' THEN total ELSE 0 END) as cash_sales,
            SUM(CASE WHEN payment_method = 'card' THEN total ELSE 0 END) as card_sales,
            SUM(CASE WHEN payment_method = 'transfer' THEN total ELSE 0 END) as transfer_sales,
            COUNT(*) as total_sales,
            SUM(total) as total_amount
          FROM sales 
          WHERE CAST(created_at AS DATE) = CAST(GETDATE() AS DATE) 
            AND is_void = 0";

$stmt = $conn->prepare($query);
$stmt->execute();
$dailySales = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<h2>Ventas del día en la tabla sales:</h2>";
echo "<pre>";
print_r($dailySales);
echo "</pre>";

// Verificar la tabla cash_register
$query = "SELECT * FROM cash_register WHERE status = 'open'";
$stmt = $conn->prepare($query);
$stmt->execute();
$cashData = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<h2>Datos en cash_register:</h2>";
echo "<pre>";
print_r($cashData);
echo "</pre>";
