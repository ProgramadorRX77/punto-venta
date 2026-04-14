<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Prueba de Redirección</h1>";

// Probar si las rutas existen
$paths = [
    '/practicas/ferreteria/views/admin/dashboard.php' => 'Dashboard Admin',
    '/practicas/ferreteria/views/user/dashboard.php' => 'Dashboard User',
    '/practicas/ferreteria/views/login/index.php' => 'Login'
];

foreach ($paths as $path => $name) {
    $fullPath = $_SERVER['DOCUMENT_ROOT'] . $path;
    if (file_exists($fullPath)) {
        echo "✅ $name: $path - Existe<br>";
    } else {
        echo "❌ $name: $path - NO EXISTE<br>";
    }
}

// Probar sesión
session_start();
echo "<h2>Prueba de Sesión</h2>";
$_SESSION['test'] = 'valor de prueba';
echo "Sesión ID: " . session_id() . "<br>";
echo "Variable de prueba: " . ($_SESSION['test'] ?? 'no definida') . "<br>";

// Link para probar login
echo "<h2>Prueba de Login</h2>";
echo "<a href='/practicas/ferreteria/views/login/index.php'>Ir al Login</a>";
