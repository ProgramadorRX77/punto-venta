<?php
// Archivo: add_sample_images.php
// Ejecutar una sola vez para agregar imágenes de ejemplo

require_once 'config/database.php';

echo "<h1>Agregando imágenes de ejemplo a productos</h1>";

try {
    $db = new Database();
    $conn = $db->getConnection();

    // URL de imágenes de ejemplo (placeholder images)
    $sampleImages = [
        '1004425' => 'https://via.placeholder.com/300x200/3498db/ffffff?text=Martillo',
        '02' => 'https://via.placeholder.com/300x200/e74c3c/ffffff?text=Cierra+Circular'
    ];

    // Descargar y guardar imágenes
    foreach ($sampleImages as $code => $url) {
        // Obtener el producto
        $query = "SELECT id FROM products WHERE code = :code";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':code', $code);
        $stmt->execute();
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($product) {
            // Descargar imagen
            $imageData = file_get_contents($url);
            if ($imageData) {
                $filename = $code . '_' . uniqid() . '.png';
                $filepath = __DIR__ . '/uploads/products/' . $filename;
                file_put_contents($filepath, $imageData);

                // Actualizar producto con la imagen
                $update = "UPDATE products SET image_url = :image_url WHERE id = :id";
                $updateStmt = $conn->prepare($update);
                $updateStmt->bindParam(':image_url', $filename);
                $updateStmt->bindParam(':id', $product['id']);
                $updateStmt->execute();

                echo "✅ Imagen agregada para producto código: $code<br>";
            } else {
                echo "❌ Error al descargar imagen para: $code<br>";
            }
        } else {
            echo "❌ Producto no encontrado: $code<br>";
        }
    }

    echo "<br>¡Proceso completado! <a href='views/admin/products/index.php'>Ver productos</a>";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
