<?php
/**
 * Archivo de prueba para verificar la conexión a la base de datos
 */

require_once 'config/database.php';
require_once 'config/session.php';
require_once 'config/constants.php';

echo "<h1>Prueba de Configuración - Ferretería</h1>";

// Probar conexión a base de datos
echo "<h2>1. Probando conexión a SQL Server:</h2>";
try {
    $database = new Database();
    $conn = $database->getConnection();
    echo "✅ Conexión exitosa a SQL Server!<br>";
    
    // Probar consulta simple
    $stmt = $conn->query("SELECT @@VERSION as version");
    $row = $stmt->fetch();
    echo "Versión de SQL Server: " . $row['version'] . "<br>";
    
} catch (Exception $e) {
    echo "❌ Error de conexión: " . $e->getMessage() . "<br>";
}

// Probar configuración de rutas
echo "<h2>2. Configuración de rutas:</h2>";
echo "BASE_PATH: " . BASE_PATH . "<br>";
echo "BASE_URL: " . BASE_URL . "<br>";
echo "UPLOAD_PATH: " . UPLOAD_PATH . "<br>";

// Probar sesión
echo "<h2>3. Estado de la sesión:</h2>";
echo "Session ID: " . session_id() . "<br>";
echo "Estado de sesión: " . (session_status() === PHP_SESSION_ACTIVE ? "Activa" : "Inactiva") . "<br>";

// Información del servidor
echo "<h2>4. Información del servidor:</h2>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Extensiones PDO disponibles: ";
$extensions = get_loaded_extensions();
$pdoExtensions = array_filter($extensions, function($ext) {
    return strpos($ext, 'pdo') !== false;
});
echo implode(', ', $pdoExtensions) . "<br>";

echo "<h2>✅ Configuración completada!</h2>";
echo "<p>Próximo paso: Crear las tablas en la base de datos usando el script en database/schema.sql</p>";
?>