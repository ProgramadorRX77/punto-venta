<?php
echo "<h1>Verificación de Rutas</h1>";

echo "<h2>Estructura de archivos:</h2>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Script Directory: " . __DIR__ . "<br><br>";

// Verificar archivos necesarios
$files = [
    'models/User.php' => 'Modelo de Usuario',
    'controllers/AuthController.php' => 'Controlador de Autenticación',
    'config/database.php' => 'Configuración BD',
    'config/session.php' => 'Configuración Sesión'
];

foreach ($files as $file => $description) {
    $fullPath = __DIR__ . '/' . $file;
    if (file_exists($fullPath)) {
        echo "✅ $description: $file<br>";
    } else {
        echo "❌ $description: $file - NO ENCONTRADO<br>";
    }
}

echo "<h2>Incluir archivos:</h2>";
try {
    require_once 'models/User.php';
    echo "✅ User.php cargado correctamente<br>";

    if (class_exists('User')) {
        echo "✅ Clase User existe<br>";
    } else {
        echo "❌ Clase User NO existe<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}
