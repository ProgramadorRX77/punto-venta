<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';

echo "<h1>Prueba de Búsqueda de Clientes</h1>";

$searchTerm = 'Cliente'; // Cambia por el nombre de tu cliente de prueba

echo "<h2>Buscando: $searchTerm</h2>";

$url = 'http://localhost/practicas/ferreteria/api/pos_api.php?action=search_clients&term=' . urlencode($searchTerm);

echo "<p>URL: $url</p>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_COOKIEFILE, __DIR__ . '/cookies.txt');
curl_setopt($ch, CURLOPT_COOKIEJAR, __DIR__ . '/cookies.txt');
$response = curl_exec($ch);
curl_close($ch);

echo "<h2>Respuesta:</h2>";
echo "<pre>";
print_r(json_decode($response, true));
echo "</pre>";
