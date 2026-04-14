<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h1>Prueba de Sale.php</h1>";

// Probar inclusión de archivos
echo "<h2>1. Verificando archivos:</h2>";

$databasePath = __DIR__ . '/config/database.php';
echo "database.php: " . (file_exists($databasePath) ? "✅ Existe" : "❌ No existe") . "<br>";

$salePath = __DIR__ . '/models/Sale.php';
echo "Sale.php: " . (file_exists($salePath) ? "✅ Existe" : "❌ No existe") . "<br>";

echo "<h2>2. Probando inclusión de database.php:</h2>";
require_once __DIR__ . '/config/database.php';
echo "✅ database.php cargado<br>";

echo "<h2>3. Probando clase Database:</h2>";
if (class_exists('Database')) {
    echo "✅ Clase Database existe<br>";
    $db = new Database();
    echo "✅ Objeto Database creado<br>";
} else {
    echo "❌ Clase Database NO existe<br>";
}

echo "<h2>4. Probando inclusión de Sale.php:</h2>";
try {
    require_once __DIR__ . '/models/Sale.php';
    echo "✅ Sale.php cargado<br>";

    if (class_exists('Sale')) {
        echo "✅ Clase Sale existe<br>";
        $sale = new Sale();
        echo "✅ Objeto Sale creado<br>";
    } else {
        echo "❌ Clase Sale NO existe<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
    echo "En archivo: " . $e->getFile() . "<br>";
    echo "Línea: " . $e->getLine() . "<br>";
}
