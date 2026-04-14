<?php
// Archivo: test_direct_upload.php
// Prueba directa de subida de imágenes

require_once 'config/database.php';
require_once 'models/Product.php';

echo "<h1>Prueba Directa de Subida de Imagen</h1>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product = new Product();

    if (isset($_FILES['test_image']) && $_FILES['test_image']['error'] === UPLOAD_ERR_OK) {
        $result = $product->uploadImage($_FILES['test_image'], 'test_product');

        if ($result['success']) {
            echo "<div style='color: green;'>✅ Imagen subida: " . $result['filename'] . "</div>";
            echo "<img src='/practicas/ferreteria/uploads/products/" . $result['filename'] . "' width='200'>";
        } else {
            echo "<div style='color: red;'>❌ Error: " . $result['message'] . "</div>";
        }
    } else {
        echo "<div style='color: red;'>❌ No se subió archivo o hubo error: " . ($_FILES['test_image']['error'] ?? 'No file') . "</div>";
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="file" name="test_image" accept="image/*" required>
    <button type="submit">Probar Subida</button>
</form>