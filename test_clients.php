<?php
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';

require_once 'config/database.php';

echo "<h1>Prueba de Clientes</h1>";

try {
    $db = new Database();
    $conn = $db->getConnection();

    // Consulta directa
    $query = "SELECT id, name, rnc, phone, email FROM clients";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $clients = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h2>Clientes en la base de datos:</h2>";
    echo "<table border='1' cellpadding='8'>";
    echo "<tr><th>ID</th><th>Nombre</th><th>RNC</th><th>Teléfono</th><th>Email</th></tr>";
    foreach ($clients as $c) {
        echo "<tr>
        <td>" . htmlspecialchars($c['id'] ?? '') . "</td>
        <td>" . htmlspecialchars($c['name'] ?? '') . "</td>
        <td>" . htmlspecialchars(isset($c['rnc']) ? $c['rnc'] : 'N/A') . "</td>
        <td>" . htmlspecialchars(isset($c['phone']) ? $c['phone'] : 'N/A') . "</td>
        <td>" . htmlspecialchars(isset($c['email']) ? $c['email'] : 'N/A') . "</td>
      </tr>";
    }
    echo "</table>";

    echo "<h2>Prueba de API:</h2>";
    $url = 'http://localhost/practicas/ferreteria/api/pos_api.php?action=search_clients&term=a';
    echo "<p>URL: $url</p>";

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_COOKIEFILE, __DIR__ . '/cookies.txt');
    curl_setopt($ch, CURLOPT_COOKIEJAR, __DIR__ . '/cookies.txt');
    $response = curl_exec($ch);
    curl_close($ch);

    echo "<h3>Respuesta de la API:</h3>";
    echo "<pre>";
    $data = json_decode($response, true);
    print_r($data);
    echo "</pre>";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
