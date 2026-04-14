<?php
$uploadPath = __DIR__ . '/uploads/products/';

echo "<h1>Verificación de permisos de uploads</h1>";

echo "Ruta: " . $uploadPath . "<br>";

if (file_exists($uploadPath)) {
    echo "✅ La carpeta existe<br>";

    if (is_writable($uploadPath)) {
        echo "✅ La carpeta tiene permisos de escritura<br>";
    } else {
        echo "❌ La carpeta NO tiene permisos de escritura<br>";
        echo "En Windows, haz clic derecho en la carpeta > Propiedades > Seguridad > Editar permisos<br>";
    }
} else {
    echo "❌ La carpeta NO existe<br>";
    echo "Creándola...<br>";
    mkdir($uploadPath, 0777, true);
    echo "✅ Carpeta creada<br>";
}

// Probar subir un archivo de prueba
$testFile = $uploadPath . 'test.txt';
if (file_put_contents($testFile, 'Test de escritura')) {
    echo "✅ Se pudo escribir un archivo de prueba<br>";
    unlink($testFile);
    echo "✅ Archivo de prueba eliminado<br>";
} else {
    echo "❌ No se pudo escribir en la carpeta<br>";
}
