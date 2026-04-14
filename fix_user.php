<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/database.php';

echo "<h1>Arreglar Usuario Administrador</h1>";

try {
    $db = new Database();
    $conn = $db->getConnection();
    echo "✅ Conexión exitosa<br><br>";

    // Eliminar usuarios existentes con conflicto
    echo "Eliminando usuarios existentes...<br>";
    $delete_query = "DELETE FROM users WHERE username = 'admin01' OR email = 'admin@ferreteria.com'";
    $delete_stmt = $conn->prepare($delete_query);
    $delete_stmt->execute();
    echo "✅ Usuarios eliminados<br><br>";

    // Crear nuevo usuario administrador
    echo "Creando nuevo usuario administrador...<br>";

    $username = 'admin01';
    $plain_password = 'admin123';
    $hashed_password = password_hash($plain_password, PASSWORD_DEFAULT);
    $email = 'admin@ferreteria.com';
    $full_name = 'Administrador Principal';
    $role = 'admin';
    $is_active = 1;

    $insert_query = "INSERT INTO users (username, password, email, full_name, role, is_active) 
                     VALUES (:username, :password, :email, :full_name, :role, :is_active)";

    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bindParam(':username', $username);
    $insert_stmt->bindParam(':password', $hashed_password);
    $insert_stmt->bindParam(':email', $email);
    $insert_stmt->bindParam(':full_name', $full_name);
    $insert_stmt->bindParam(':role', $role);
    $insert_stmt->bindParam(':is_active', $is_active);

    if ($insert_stmt->execute()) {
        echo "✅ Usuario creado exitosamente!<br><br>";

        // Verificar
        $verify_query = "SELECT id, username, email, full_name, role FROM users WHERE username = 'admin01'";
        $verify_stmt = $conn->prepare($verify_query);
        $verify_stmt->execute();
        $user = $verify_stmt->fetch(PDO::FETCH_ASSOC);

        echo "<h3>Usuario creado:</h3>";
        echo "<table border='1' cellpadding='5'>";
        foreach ($user as $key => $value) {
            echo "<tr><th>$key</th><td>$value</td></tr>";
        }
        echo "</table><br>";

        // Probar contraseña
        $test = password_verify('admin123', $hashed_password);
        echo "Prueba de contraseña: " . ($test ? "✅ Correcta" : "❌ Incorrecta") . "<br><br>";
    } else {
        echo "❌ Error al crear usuario<br>";
        print_r($insert_stmt->errorInfo());
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "<br>";
}
?>

<br>
<a href="test_login_simple.php" style="display: inline-block; padding: 10px 20px; background: #27ae60; color: white; text-decoration: none; border-radius: 5px;">Probar Login</a>
<br><br>
<a href="views/login/index.php">Ir al Login Principal</a>