<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';

require_once 'config/database.php';
require_once 'models/Product.php';
require_once 'models/Sale.php';

echo "<h1>Prueba Directa de Venta</h1>";

try {
    $db = new Database();
    $conn = $db->getConnection();

    // Verificar productos
    $query = "SELECT TOP 5 id, code, name, price, stock FROM products WHERE is_active = 1 AND stock > 0";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h2>Productos disponibles:</h2>";
    echo "<pre>";
    print_r($products);
    echo "</pre>";

    if (empty($products)) {
        echo "❌ No hay productos disponibles para vender<br>";
        exit();
    }

    // Crear venta de prueba
    $sale = new Sale();

    $testData = [
        'user_id' => 1,
        'client_id' => null,
        'subtotal' => 1000,
        'tax' => 180,
        'total' => 1180,
        'payment_method' => 'cash',
        'items' => [
            [
                'product_id' => $products[0]['id'],
                'quantity' => 1,
                'price' => $products[0]['price'],
                'subtotal' => $products[0]['price']
            ]
        ]
    ];

    echo "<h2>Enviando datos:</h2>";
    echo "<pre>";
    print_r($testData);
    echo "</pre>";

    $result = $sale->create($testData);

    echo "<h2>Resultado:</h2>";
    echo "<pre>";
    print_r($result);
    echo "</pre>";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
    echo "Archivo: " . $e->getFile() . "<br>";
    echo "Línea: " . $e->getLine() . "<br>";
}
