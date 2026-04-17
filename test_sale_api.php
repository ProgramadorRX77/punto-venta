<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';

require_once 'config/database.php';
require_once 'models/Sale.php';
require_once 'models/Product.php';
require_once 'models/CashRegister.php';

echo "<h1>Prueba de Venta - Diagnóstico</h1>";

try {
    $db = new Database();
    $conn = $db->getConnection();
    echo "✅ Conexión a BD exitosa<br>";

    // Verificar productos
    $query = "SELECT TOP 1 id, name, price, stock FROM products WHERE is_active = 1 AND stock > 0";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        echo "❌ No hay productos disponibles<br>";
        exit();
    }

    echo "✅ Producto encontrado: " . $product['name'] . "<br>";

    // Verificar caja abierta
    $query = "SELECT * FROM cash_register WHERE status = 'open' AND CAST(opening_date AS DATE) = CAST(GETDATE() AS DATE)";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $cashier = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$cashier) {
        echo "❌ No hay caja abierta. Abriendo caja de prueba...<br>";

        // Obtener usuario
        $userQuery = "SELECT TOP 1 id FROM users WHERE role = 'admin'";
        $userStmt = $conn->prepare($userQuery);
        $userStmt->execute();
        $user = $userStmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            $insert = "INSERT INTO cash_register (user_id, opening_amount, notes, status) VALUES (:user_id, 1000, 'Apertura prueba', 'open')";
            $insertStmt = $conn->prepare($insert);
            $insertStmt->bindParam(':user_id', $user['id']);
            $insertStmt->execute();
            echo "✅ Caja abierta para prueba<br>";

            // Obtener la caja recién creada
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $cashier = $stmt->fetch(PDO::FETCH_ASSOC);
        }
    } else {
        echo "✅ Caja abierta encontrada - ID: " . $cashier['id'] . "<br>";
    }

    // Crear venta de prueba
    $sale = new Sale();

    $saleData = [
        'user_id' => 1,
        'client_id' => null,
        'subtotal' => $product['price'],
        'tax' => $product['price'] * 0.18,
        'total' => $product['price'] * 1.18,
        'payment_method' => 'cash',
        'items' => [
            [
                'product_id' => $product['id'],
                'quantity' => 1,
                'price' => $product['price'],
                'subtotal' => $product['price']
            ]
        ]
    ];

    echo "<h2>Enviando datos de venta:</h2>";
    echo "<pre>";
    print_r($saleData);
    echo "</pre>";

    $result = $sale->create($saleData);

    echo "<h2>Resultado:</h2>";
    echo "<pre>";
    print_r($result);
    echo "</pre>";

    if ($result['success']) {
        // Actualizar caja
        $update = "UPDATE cash_register SET cash_sales = cash_sales + :amount WHERE id = :id";
        $updateStmt = $conn->prepare($update);
        $updateStmt->bindParam(':amount', $saleData['total']);
        $updateStmt->bindParam(':id', $cashier['id']);
        $updateStmt->execute();
        echo "✅ Caja actualizada con venta de RD$ " . $saleData['total'] . "<br>";

        // Mostrar nuevo estado
        $stmt = $conn->prepare("SELECT * FROM cash_register WHERE id = :id");
        $stmt->bindParam(':id', $cashier['id']);
        $stmt->execute();
        $updated = $stmt->fetch(PDO::FETCH_ASSOC);

        echo "<h2>Nuevo estado de la caja:</h2>";
        echo "<pre>";
        print_r($updated);
        echo "</pre>";

        $expected = $updated['opening_amount'] + $updated['cash_sales'] - $updated['expenses'];
        echo "<strong>Efectivo esperado: RD$ " . number_format($expected, 2) . "</strong><br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
    echo "Archivo: " . $e->getFile() . "<br>";
    echo "Línea: " . $e->getLine() . "<br>";
}
