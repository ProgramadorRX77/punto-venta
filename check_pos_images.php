<?php
require_once 'config/database.php';

echo "<h1>Verificación de Imágenes para POS</h1>";

$db = new Database();
$conn = $db->getConnection();

$query = "SELECT id, code, name, image_url FROM products WHERE is_active = 1";
$stmt = $conn->prepare($query);
$stmt->execute();
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<table border='1' cellpadding='8'>";
echo "<tr><th>ID</th><th>Código</th><th>Nombre</th><th>image_url en BD</th><th>URL Generada</th><th>Archivo existe?</th><th>Vista</th></tr>";

foreach ($products as $p) {
    $url1 = '/practicas/ferreteria/uploads/products/' . $p['image_url'];
    $url2 = '/practicas/ferreteria/uploads/products/' . $p['image_url'];

    $filePath = $_SERVER['DOCUMENT_ROOT'] . '/practicas/ferreteria/uploads/products/' . $p['image_url'];
    $fileExists = ($p['image_url'] && file_exists($filePath)) ? '✅ Sí' : '❌ No';

    echo "处";
    echo "<td>{$p['id']}</td>";
    echo "<td>{$p['code']}</td>";
    echo "<td>{$p['name']}</td>";
    echo "<td>" . ($p['image_url'] ?: 'NULL') . "</td>";
    echo "<td>{$url1}</td>";
    echo "<td>{$fileExists}</td>";
    echo "<td>";
    if ($fileExists === '✅ Sí') {
        echo "<img src='{$url1}' width='50' height='50' style='object-fit:cover'>";
    } else {
        echo "No existe";
    }
    echo "</td>";
    echo "</tr>";
}
echo "</table>";
