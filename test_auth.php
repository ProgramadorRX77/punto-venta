<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';
require_once 'models/User.php';

echo "<h1>Prueba de Autenticación</h1>";

// Probar conexión a la base de datos
echo "<h2>1. Probando conexión:</h2>";
try {
    $db = new Database();
    $conn = $db->getConnection();
    echo "✅ Conexión exitosa<br>";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}

// Probar buscar usuario
echo "<h2>2. Probando búsqueda de usuario:</h2>";
$username = 'admin01';
$user = new User();

$query = "SELECT id, username, password, email, full_name, role, is_active 
          FROM users 
          WHERE username = :username OR email = :email";

$stmt = $conn->prepare($query);
$stmt->bindParam(':username', $username);
$stmt->bindParam(':email', $username);
$stmt->execute();

if ($stmt->rowCount() > 0) {
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✅ Usuario encontrado:<br>";
    echo "<pre>";
    print_r($row);
    echo "</pre>";

    // Probar verificación de contraseña
    echo "<h2>3. Probando verificación de contraseña:</h2>";
    $password = 'admin123';
    if (password_verify($password, $row['password'])) {
        echo "✅ Contraseña correcta<br>";
    } else {
        echo "❌ Contraseña incorrecta<br>";
        echo "Hash almacenado: " . $row['password'] . "<br>";
        echo "Para generar un nuevo hash, ejecuta: password_hash('admin123', PASSWORD_DEFAULT)<br>";
    }
} else {
    echo "❌ Usuario no encontrado<br>";
    echo "<h3>Insertando usuario de prueba...</h3>";

    $hashed = password_hash('admin123', PASSWORD_DEFAULT);
    $query = "INSERT INTO users (username, password, email, full_name, role, is_active) 
              VALUES ('admin01', :password, 'admin@ferreteria.com', 'Administrador', 'admin', 1)";

    $stmt = $conn->prepare($query);
    $stmt->bindParam(':password', $hashed);

    if ($stmt->execute()) {
        echo "✅ Usuario de prueba creado exitosamente<br>";
        echo "Usuario: admin01<br>";
        echo "Contraseña: admin123<br>";
    } else {
        echo "❌ Error al crear usuario<br>";
    }
}
