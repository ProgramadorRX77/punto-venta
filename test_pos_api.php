<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['user_role'] = 'user';

$url = 'http://localhost/practicas/ferreteria/api/pos_api.php?action=get_products';

echo "<h1>Prueba de API POS</h1>";
echo "<h2>URL: $url</h2>";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

echo "<h3>Respuesta:</h3>";
echo "<pre>";
print_r(json_decode($response, true));
echo "</pre>";
