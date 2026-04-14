<?php
// test_api.php - Prueba directa de la API
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';

echo "<h1>Prueba de API - Buscar Productos</h1>";

$term = 'cerrucho';

try {
    $db = new Database();
    $conn = $db->getConnection();
    echo "✅ Conexión exitosa<br><br>";

    // Consulta directa
    $query = "SELECT id, code, name, price, stock, image_url 
              FROM products 
              WHERE is_active = 1 AND stock > 0 
              AND (name LIKE ? OR code LIKE ?)
              ORDER BY name ASC";

    $searchTerm = "%$term%";
    $stmt = $conn->prepare($query);
    $stmt->bindParam(1, $searchTerm);
    $stmt->bindParam(2, $searchTerm);
    $stmt->execute();

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<h2>Resultados de búsqueda para '$term':</h2>";
    echo "<pre>";
    print_r($products);
    echo "</pre>";

    echo "<h2>JSON de respuesta:</h2>";
    echo "<pre>";
    echo json_encode($products, JSON_PRETTY_PRINT);
    echo "</pre>";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
    echo "En línea: " . $e->getLine() . "<br>";
}
