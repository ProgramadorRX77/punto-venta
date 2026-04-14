<?php
// check_images.php
echo "<h1>Verificar imágenes de productos</h1>";

$uploadPath = __DIR__ . '/uploads/products/';
echo "Ruta de uploads: " . $uploadPath . "<br>";

if (is_dir($uploadPath)) {
    $files = scandir($uploadPath);
    echo "<h3>Archivos en uploads/products/:</h3>";
    echo "<ul>";
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            echo "<li>" . $file . " - " . round(filesize($uploadPath . $file) / 1024, 2) . " KB</li>";
        }
    }
    echo "</ul>";
} else {
    echo "❌ La carpeta uploads/products/ no existe<br>";
}

// Verificar productos en BD
require_once 'config/database.php';
$db = new Database();
$conn = $db->getConnection();

$query = "SELECT id, code, name, image_url FROM products WHERE image_url IS NOT NULL AND image_url != ''";
$stmt = $conn->prepare($query);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h3>Productos con imagen en BD:</h3>";
echo "<table border='1'>";
echo "<tr><th>ID</th><th>Código</th><th>Nombre</th><th>Imagen</th><th>Archivo existe?</th></tr>";
foreach ($products as $p) {
    $fileExists = file_exists($uploadPath . $p['image_url']);
    echo "<tr>";
    echo "<td>{$p['id']}</td>";
    echo "<td>{$p['code']}</td>";
    echo "<td>{$p['name']}</td>";
    echo "<td>{$p['image_url']}</td>";
    echo "<td>" . ($fileExists ? '✅ Sí' : '❌ No') . "</td>";
    echo "</tr>";
}
echo "</table>";
