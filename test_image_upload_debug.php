<?php
// Archivo: test_image_upload_debug.php
// Prueba específica para depurar la subida de imágenes

error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('log_errors', 1);

require_once 'models/Product.php';

echo "<h1>Prueba de Subida de Imágenes - Debug</h1>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<h2>Resultado de la prueba:</h2>";

    // Verificar si se subió archivo
    if (isset($_FILES['test_image'])) {
        echo "<pre>";
        echo "Datos del archivo recibido:\n";
        print_r($_FILES['test_image']);
        echo "</pre>";

        // Crear instancia de Product
        $product = new Product();

        // Probar subida
        $result = $product->uploadImage($_FILES['test_image'], 'test_product_' . time());

        echo "<h3>Resultado de uploadImage():</h3>";
        echo "<pre>";
        print_r($result);
        echo "</pre>";

        if ($result['success']) {
            echo "<div style='color: green; padding: 10px; border: 1px solid green; margin: 10px 0;'>";
            echo "✅ Imagen subida exitosamente!<br>";
            echo "Nombre del archivo: " . $result['filename'] . "<br>";
            echo "URL de la imagen: /practicas/ferreteria/uploads/products/" . $result['filename'] . "<br>";
            echo "<img src='/practicas/ferreteria/uploads/products/" . $result['filename'] . "' style='max-width: 200px; margin-top: 10px;'>";
            echo "</div>";
        } else {
            echo "<div style='color: red; padding: 10px; border: 1px solid red; margin: 10px 0;'>";
            echo "❌ Error: " . $result['message'];
            echo "</div>";
        }
    } else {
        echo "<div style='color: red;'>No se recibió ningún archivo</div>";
    }
}
?>

<h2>Formulario de Prueba</h2>
<form method="POST" enctype="multipart/form-data">
    <div style="margin: 10px 0;">
        <label>Selecciona una imagen:</label><br>
        <input type="file" name="test_image" accept="image/*" required>
    </div>
    <button type="submit">Probar Subida</button>
</form>

<?php
// Mostrar información de la carpeta de uploads
echo "<h2>Información de la carpeta uploads:</h2>";
$uploadPath = __DIR__ . '/uploads/products/';
echo "Ruta absoluta: " . $uploadPath . "<br>";
echo "Existe: " . (file_exists($uploadPath) ? "Sí" : "No") . "<br>";
echo "Permisos de escritura: " . (is_writable($uploadPath) ? "Sí" : "No") . "<br>";

// Listar archivos existentes
echo "<h3>Archivos existentes en uploads/products/:</h3>";
if ($handle = opendir($uploadPath)) {
    echo "<ul>";
    while (false !== ($entry = readdir($handle))) {
        if ($entry != "." && $entry != "..") {
            echo "<li>" . $entry . " - " . round(filesize($uploadPath . $entry) / 1024, 2) . " KB</li>";
        }
    }
    closedir($handle);
    echo "</ul>";
} else {
    echo "No se pudo leer la carpeta";
}
?>