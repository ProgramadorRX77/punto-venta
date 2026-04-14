<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';
$_SESSION['full_name'] = 'Administrador';

require_once 'config/database.php';

echo "<h1>Prueba de API de Ventas</h1>";

// Verificar usuarios
$db = new Database();
$conn = $db->getConnection();

$query = "SELECT id, username FROM users";
$stmt = $conn->prepare($query);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>Usuarios disponibles:</h2>";
echo "<pre>";
print_r($users);
echo "</pre>";

// Datos de prueba para la venta
$testData = [
    'action' => 'process_sale',
    'data' => [
        'client_id' => null,
        'payment_method' => 'cash',
        'items' => [
            [
                'product_id' => 4,
                'quantity' => 1,
                'price' => 1000,
                'subtotal' => 1000
            ]
        ]
    ]
];

echo "<h2>Enviando datos de venta:</h2>";
echo "<pre>";
print_r($testData);
echo "</pre>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/practicas/ferreteria/api/pos_api.php');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($testData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEFILE, __DIR__ . '/cookies.txt');
curl_setopt($ch, CURLOPT_COOKIEJAR, __DIR__ . '/cookies.txt');
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<h2>Respuesta HTTP: $httpCode</h2>";
echo "<h2>Respuesta:</h2>";
echo "<pre>";
print_r(json_decode($response, true));
echo "</pre>";
