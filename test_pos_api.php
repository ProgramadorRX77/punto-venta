<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';

require_once 'config/database.php';
require_once 'controllers/SaleController.php';

echo "<h1>Prueba de API POS</h1>";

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

echo "<h2>Enviando datos:</h2>";
echo "<pre>";
print_r($testData);
echo "</pre>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/practicas/punto-venta/api/pos_api.php');
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($testData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<h2>HTTP Status: $httpCode</h2>";
echo "<h2>Respuesta:</h2>";
echo "<pre>";
print_r(json_decode($response, true));
echo "</pre>";
