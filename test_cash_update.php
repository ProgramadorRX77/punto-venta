<?php
require_once 'config/database.php';

echo "<h1>Prueba de Actualización de Caja</h1>";

$db = new Database();
$conn = $db->getConnection();

// Verificar caja abierta
$query = "SELECT * FROM cash_register WHERE status = 'open' AND CAST(opening_date AS DATE) = CAST(GETDATE() AS DATE)";
$stmt = $conn->prepare($query);
$stmt->execute();
$cashier = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cashier) {
    echo "❌ No hay una caja abierta para hoy<br>";
    echo "<a href='views/admin/cash/index.php'>Abrir Caja</a>";
    exit();
}

echo "<h2>Caja actual:</h2>";
echo "<pre>";
print_r($cashier);
echo "</pre>";

// Simular una venta
$amount = 1180; // Monto de prueba

echo "<h2>Simulando venta de RD$ $amount</h2>";

// Actualizar caja
$update = "UPDATE cash_register SET cash_sales = cash_sales + :amount WHERE id = :id";
$stmt = $conn->prepare($update);
$stmt->bindParam(':amount', $amount);
$stmt->bindParam(':id', $cashier['id']);

if ($stmt->execute()) {
    echo "✅ Caja actualizada correctamente<br>";

    // Verificar nuevo estado
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $newCashier = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "<h2>Nuevo estado de la caja:</h2>";
    echo "<pre>";
    print_r($newCashier);
    echo "</pre>";

    echo "<h3>Cálculo esperado:</h3>";
    $expected = $cashier['opening_amount'] + $newCashier['cash_sales'] - $newCashier['expenses'];
    echo "Monto inicial: RD$ " . number_format($cashier['opening_amount'], 2) . "<br>";
    echo "Ventas efectivo: RD$ " . number_format($newCashier['cash_sales'], 2) . "<br>";
    echo "Gastos: RD$ " . number_format($newCashier['expenses'], 2) . "<br>";
    echo "Total esperado: RD$ " . number_format($expected, 2) . "<br>";
} else {
    echo "❌ Error al actualizar caja<br>";
}
