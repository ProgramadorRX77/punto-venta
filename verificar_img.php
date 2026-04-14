<?php
// Archivo: test_images.php
// Verificar que las imágenes se están mostrando correctamente

require_once 'config/database.php';
require_once 'models/Product.php';

echo "<h1>Verificación de Imágenes de Productos</h1>";

try {
    $db = new Database();
    $conn = $db->getConnection();
    $product = new Product();

    // Obtener productos
    $query = "SELECT id, code, name, image_url FROM products";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>ID</th><th>Código</th><th>Nombre</th><th>Imagen URL</th><th>Archivo existe?</th><th>Vista Previa</th></tr>";

    foreach ($products as $prod) {
        $imageUrl = $product->getImageUrl($prod['image_url']);
        $fileExists = $prod['image_url'] ? file_exists(__DIR__ . '/uploads/products/' . $prod['image_url']) : false;

        echo "<tr>";
        echo "<td>{$prod['id']}</td>";
        echo "<td>{$prod['code']}</td>";
        echo "<td>{$prod['name']}</td>";
        echo "<td>{$imageUrl}</td>";
        echo "<td>" . ($fileExists ? "✅ Sí" : "❌ No") . "</td>";
        echo "<td><img src='{$imageUrl}' width='50' height='50' style='object-fit: cover;' onerror='this.src=\"/practicas/ferreteria/assets/img/no-image.png\"'></td>";
        echo "</tr>";
    }

    echo "</table>";

    echo "<br><h3>Ruta de uploads:</h3>";
    echo "Ruta absoluta: " . __DIR__ . "/uploads/products/<br>";
    echo "URL: /practicas/ferreteria/uploads/products/<br>";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
