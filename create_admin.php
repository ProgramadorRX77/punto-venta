<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';

echo "<h1>Crear Usuario Administrador</h1>";

try {
    $database = new Database();
    $conn = $database->getConnection();
    echo "✅ Conexión exitosa<br><br>";

    // Verificar si el usuario ya existe
    $query = "SELECT id FROM users WHERE username = 'admin01' OR email = 'admin@ferreteria.com'";
    $stmt = $conn->prepare($query);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        echo "⚠️ El usuario admin01 ya existe.<br>";
        echo "Eliminando usuario existente...<br>";

        // Eliminar usuario existente
        $query = "DELETE FROM users WHERE username = 'admin01' OR email = 'admin@ferreteria.com'";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        echo "✅ Usuario eliminado<br><br>";
    }

    // Crear nuevo usuario administrador
    $username = 'admin01';
    $password = 'admin123';
    $email = 'admin@ferreteria.com';
    $full_name = 'Administrador Principal';
    $role = 'admin';
    $is_active = 1;

    // Generar hash de contraseña
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    echo "Creando nuevo usuario administrador...<br>";
    echo "Usuario: admin01<br>";
    echo "Contraseña: admin123<br>";
    echo "Email: admin@ferreteria.com<br><br>";

    $query = "INSERT INTO users (username, password, email, full_name, role, is_active) 
              VALUES (:username, :password, :email, :full_name, :role, :is_active)";

    $stmt = $conn->prepare($query);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':password', $hashed_password);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':full_name', $full_name);
    $stmt->bindParam(':role', $role);
    $stmt->bindParam(':is_active', $is_active);

    if ($stmt->execute()) {
        echo "✅ Usuario administrador creado exitosamente!<br><br>";

        // Verificar el usuario creado
        $query = "SELECT id, username, email, full_name, role, is_active FROM users WHERE username = 'admin01'";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        echo "<h3>Usuario creado:</h3>";
        echo "<pre>";
        print_r($user);
        echo "</pre>";

        // Probar verificación de contraseña
        echo "<h3>Probando verificación de contraseña:</h3>";
        $test_password = 'admin123';
        if (password_verify($test_password, $hashed_password)) {
            echo "✅ Contraseña verificada correctamente<br>";
        } else {
            echo "❌ Error en verificación de contraseña<br>";
        }

        echo "<br><a href='views/login/index.php'>Ir al Login</a>";
    } else {
        echo "❌ Error al crear usuario<br>";
        print_r($stmt->errorInfo());
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
    echo "En archivo: " . $e->getFile() . "<br>";
    echo "Línea: " . $e->getLine() . "<br>";
}
