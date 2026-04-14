<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__ . '/config/database.php';

echo "<h1>Depuración de Login</h1>";

// Datos de prueba
$test_username = 'admin01';
$test_password = 'admin123';

echo "<h2>1. Probando conexión a la base de datos:</h2>";
try {
    $db = new Database();
    $conn = $db->getConnection();
    echo "✅ Conexión exitosa<br>";
} catch (Exception $e) {
    echo "❌ Error de conexión: " . $e->getMessage() . "<br>";
    die();
}

echo "<h2>2. Buscando usuario '$test_username':</h2>";

// CORREGIDO: Usar FETCH en lugar de rowCount()
$query = "SELECT id, username, password, email, full_name, role, is_active 
          FROM users 
          WHERE username = :username_param OR email = :email_param";
$stmt = $conn->prepare($query);
$stmt->bindParam(':username_param', $test_username);
$stmt->bindParam(':email_param', $test_username);
$stmt->execute();

// En SQL Server, rowCount() puede devolver -1, mejor usar fetch
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    echo "✅ Usuario encontrado<br>";

    echo "<h3>Usuario encontrado:</h3>";
    echo "<table border='1' cellpadding='5'>";
    foreach ($user as $key => $value) {
        echo "处";
        echo "<th><strong>" . $key . "</strong></th>";
        if ($key == 'password') {
            echo "<td>" . htmlspecialchars($value) . " (longitud: " . strlen($value) . ")</td>";
        } else {
            echo "<td>" . htmlspecialchars($value) . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";

    echo "<h2>3. Probando verificación de contraseña:</h2>";

    $verify_result = password_verify($test_password, $user['password']);
    echo "password_verify(): " . ($verify_result ? "✅ VERDADERO" : "❌ FALSO") . "<br>";

    if (!$verify_result) {
        echo "<h2>4. Actualizando contraseña...</h2>";

        $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
        echo "Nuevo hash: " . $new_hash . "<br>";

        $update_query = "UPDATE users SET password = :new_password WHERE id = :id";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bindParam(':new_password', $new_hash);
        $update_stmt->bindParam(':id', $user['id']);

        if ($update_stmt->execute()) {
            echo "✅ Contraseña actualizada<br>";

            // Verificar nuevamente
            $verify_again = password_verify($test_password, $new_hash);
            echo "Verificación después de actualizar: " . ($verify_again ? "✅ EXITOSO" : "❌ FALLIDO") . "<br>";
        } else {
            echo "❌ Error al actualizar<br>";
        }
    } else {
        echo "✅ La contraseña ya es correcta<br>";
    }
} else {
    echo "❌ Usuario no encontrado<br>";

    echo "<h2>Eliminando usuarios existentes con el mismo email...</h2>";

    // Eliminar usuarios con el mismo email o username
    $delete_query = "DELETE FROM users WHERE email = 'admin@ferreteria.com' OR username = 'admin01'";
    $delete_stmt = $conn->prepare($delete_query);
    $delete_stmt->execute();
    echo "✅ Usuarios existentes eliminados<br>";

    echo "<h2>Insertando usuario de prueba...</h2>";

    $new_hash = password_hash($test_password, PASSWORD_DEFAULT);
    $insert_query = "INSERT INTO users (username, password, email, full_name, role, is_active) 
                     VALUES (:username, :password, :email, :full_name, :role, :is_active)";

    $insert_stmt = $conn->prepare($insert_query);
    $insert_stmt->bindParam(':username', $test_username);
    $insert_stmt->bindParam(':password', $new_hash);
    $email = 'admin@ferreteria.com';
    $full_name = 'Administrador';
    $role = 'admin';
    $is_active = 1;
    $insert_stmt->bindParam(':email', $email);
    $insert_stmt->bindParam(':full_name', $full_name);
    $insert_stmt->bindParam(':role', $role);
    $insert_stmt->bindParam(':is_active', $is_active);

    if ($insert_stmt->execute()) {
        echo "✅ Usuario insertado correctamente<br>";
        echo "Usuario: admin01<br>";
        echo "Contraseña: admin123<br>";
    } else {
        echo "❌ Error al insertar usuario<br>";
        print_r($insert_stmt->errorInfo());
    }
}

echo "<h2>5. Verificar usuarios en la base de datos:</h2>";
$list_query = "SELECT id, username, email, full_name, role, is_active FROM users";
$list_stmt = $conn->prepare($list_query);
$list_stmt->execute();
$users = $list_stmt->fetchAll(PDO::FETCH_ASSOC);

if (count($users) > 0) {
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>ID</th><th>Username</th><th>Email</th><th>Nombre</th><th>Rol</th><th>Activo</th></tr>";
    foreach ($users as $u) {
        echo "<tr>";
        echo "<td>" . $u['id'] . "</td>";
        echo "<td>" . $u['username'] . "</td>";
        echo "<td>" . $u['email'] . "</td>";
        echo "<td>" . $u['full_name'] . "</td>";
        echo "<td>" . $u['role'] . "</td>";
        echo "<td>" . ($u['is_active'] ? 'Sí' : 'No') . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "❌ No hay usuarios en la base de datos<br>";
}

echo "<h2>6. Probar login</h2>";
echo "<form method='POST' action='test_login_simple.php'>";
echo "<input type='text' name='username' value='admin01' placeholder='Usuario'><br>";
echo "<input type='password' name='password' value='admin123' placeholder='Contraseña'><br>";
echo "<button type='submit'>Probar Login</button>";
echo "</form>";

echo "<br><a href='views/login/index.php'>Ir al Login Principal</a>";
