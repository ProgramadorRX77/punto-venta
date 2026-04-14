<?php
require_once 'config/database.php';

echo "<h1>Sincronizar Ventas con Caja</h1>";

$db = new Database();
$conn = $db->getConnection();

// Obtener la caja abierta de hoy
$query = "SELECT id FROM cash_register 
          WHERE status = 'open' 
          AND CAST(opening_date AS DATE) = CAST(GETDATE() AS DATE)";
$stmt = $conn->prepare($query);
$stmt->execute();
$cashier = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$cashier) {
    echo "❌ No hay una caja abierta para hoy<br>";
    exit();
}

echo "✅ Caja abierta encontrada - ID: " . $cashier['id'] . "<br><br>";

// Obtener ventas del día por método de pago
$query = "SELECT 
            SUM(CASE WHEN payment_method = 'cash' THEN total ELSE 0 END) as cash_sales,
            SUM(CASE WHEN payment_method = 'card' THEN total ELSE 0 END) as card_sales,
            SUM(CASE WHEN payment_method = 'transfer' THEN total ELSE 0 END) as transfer_sales
          FROM sales 
          WHERE CAST(created_at AS DATE) = CAST(GETDATE() AS DATE) 
            AND is_void = 0";
$stmt = $conn->prepare($query);
$stmt->execute();
$sales = $stmt->fetch(PDO::FETCH_ASSOC);

echo "<h2>Ventas del día:</h2>";
echo "Efectivo: RD$ " . number_format($sales['cash_sales'], 2) . "<br>";
echo "Tarjeta: RD$ " . number_format($sales['card_sales'], 2) . "<br>";
echo "Transferencia: RD$ " . number_format($sales['transfer_sales'], 2) . "<br><br>";

// Actualizar la caja con las ventas
$update = "UPDATE cash_register 
           SET cash_sales = :cash_sales,
               card_sales = :card_sales,
               transfer_sales = :transfer_sales
           WHERE id = :id";
$stmt = $conn->prepare($update);
$stmt->bindParam(':cash_sales', $sales['cash_sales']);
$stmt->bindParam(':card_sales', $sales['card_sales']);
$stmt->bindParam(':transfer_sales', $sales['transfer_sales']);
$stmt->bindParam(':id', $cashier['id']);

if ($stmt->execute()) {
    echo "✅ Caja actualizada correctamente<br>";

    // Verificar resultado
    $query = "SELECT cash_sales, card_sales, transfer_sales FROM cash_register WHERE id = :id";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(':id', $cashier['id']);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    echo "<h3>Nuevos valores en caja:</h3>";
    echo "Efectivo: RD$ " . number_format($result['cash_sales'], 2) . "<br>";
    echo "Tarjeta: RD$ " . number_format($result['card_sales'], 2) . "<br>";
    echo "Transferencia: RD$ " . number_format($result['transfer_sales'], 2) . "<br>";
} else {
    echo "❌ Error al actualizar caja<br>";
}
