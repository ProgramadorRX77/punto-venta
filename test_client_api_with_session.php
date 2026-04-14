<?php
// Iniciar sesión manualmente
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';
$_SESSION['user_role'] = 'admin';
$_SESSION['full_name'] = 'Administrador';

echo "<h1>Prueba de API de Clientes con Sesión</h1>";

$testData = [
    'name' => 'Cliente de Prueba',
    'rnc' => '12345678901',
    'email' => 'test@example.com',
    'phone' => '809-555-1234',
    'address' => 'Calle Principal #123'
];

echo "<h2>Enviando datos:</h2>";
echo "<pre>";
print_r($testData);
echo "</pre>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/practicas/ferreteria/api/clients_api.php');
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
