<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'models/Backup.php';

echo "<h1>Prueba de la Clase Backup</h1>";

try {
    $backup = new Backup();

    echo "<h2>Verificando métodos:</h2>";

    // Verificar si existe el método getStats
    if (method_exists($backup, 'getStats')) {
        echo "✅ Método getStats() existe<br>";
        $stats = $backup->getStats();
        echo "<pre>";
        print_r($stats);
        echo "</pre>";
    } else {
        echo "❌ Método getStats() NO existe<br>";
    }

    // Verificar si existe el método listBackups
    if (method_exists($backup, 'listBackups')) {
        echo "✅ Método listBackups() existe<br>";
        $backups = $backup->listBackups();
        echo "Total backups: " . count($backups) . "<br>";
    } else {
        echo "❌ Método listBackups() NO existe<br>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
    echo "Archivo: " . $e->getFile() . "<br>";
    echo "Línea: " . $e->getLine() . "<br>";
}
