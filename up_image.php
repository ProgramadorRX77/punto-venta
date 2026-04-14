<?php
// Archivo: upload_product_images.php
// Para subir imágenes manualmente a productos existentes

require_once 'config/database.php';
require_once 'models/Product.php';

echo "<h1>Subir imágenes a productos existentes</h1>";

try {
    $db = new Database();
    $conn = $db->getConnection();
    $product = new Product();

    // Obtener todos los productos sin imagen
    $query = "SELECT id, code, name FROM products WHERE image_url IS NULL OR image_url = ''";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (empty($products)) {
        echo "✅ Todos los productos ya tienen imagen";
    } else {
        echo "<h3>Productos sin imagen (" . count($products) . "):</h3>";
        echo "<form method='POST' enctype='multipart/form-data'>";
        echo "<table border='1' cellpadding='10'>";
        echo "<tr><th>ID</th><th>Código</th><th>Nombre</th><th>Imagen</th></tr>";

        foreach ($products as $prod) {
            echo "<tr>";
            echo "<td>{$prod['id']}</td>";
            echo "<td>{$prod['code']}</td>";
            echo "<td>{$prod['name']}</td>";
            echo "<td><input type='file' name='image_{$prod['id']}' accept='image/*'></td>";
            echo "</tr>";
        }

        echo "</table>";
        echo "<br><button type='submit' class='btn-primary'>Subir Imágenes</button>";
        echo "</form>";
    }

    // Procesar subida
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        foreach ($products as $prod) {
            $fieldName = "image_{$prod['id']}";
            if (isset($_FILES[$fieldName]) && $_FILES[$fieldName]['error'] === UPLOAD_ERR_OK) {
                $result = $product->uploadImage($_FILES[$fieldName], $prod['code']);
                if ($result['success']) {
                    // Actualizar producto
                    $update = "UPDATE products SET image_url = :image_url WHERE id = :id";
                    $updateStmt = $conn->prepare($update);
                    $updateStmt->bindParam(':image_url', $result['filename']);
                    $updateStmt->bindParam(':id', $prod['id']);
                    $updateStmt->execute();
                    echo "<p>✅ Imagen subida para: {$prod['name']}</p>";
                } else {
                    echo "<p>❌ Error para {$prod['name']}: {$result['message']}</p>";
                }
            }
        }
        echo "<p><a href='views/admin/products/index.php'>Ver productos</a></p>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
