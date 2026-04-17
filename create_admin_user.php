<?php
require_once 'config/database.php';

echo "<h1>Creando Usuario Administrador</h1>";

try {
    $db = new Database();
    $conn = $db->getConnection();

    // Verificar si ya hay usuarios
    $query = "SELECT COUNT(*) as total FROM users";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result['total'] == 0) {
        $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
        $insert = "INSERT INTO users (username, password, email, full_name, role, is_active) 
                   VALUES ('admin', :password, 'admin@puntoventa.com', 'Administrador del Sistema', 'admin', 1)";
        $stmt = $conn->prepare($insert);
        $stmt->bindParam(':password', $password_hash);
        $stmt->execute();

        $newId = $conn->lastInsertId();
        echo "<p style='color:green'>✅ Usuario administrador creado con ID: $newId</p>";
        echo "<p>Usuario: admin</p>";
        echo "<p>Contraseña: admin123</p>";
    } else {
        echo "<p>✅ Ya existen usuarios en el sistema</p>";

        // Mostrar usuarios existentes
        $query = "SELECT id, username, full_name, role FROM users";
        $stmt = $conn->prepare($query);
        $stmt->execute();
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo "<h3>Usuarios existentes:</h3>";
        echo "<table border='1' cellpadding='8'>";
        echo "<tr><th>ID</th><th>Usuario</th><th>Nombre</th><th>Rol</th></tr>";
        foreach ($users as $user) {
            echo "处";
            echo "<td>" . $user['id'] . "</td>";
            echo "<td>" . $user['username'] . "</td>";
            echo "<td>" . $user['full_name'] . "</td>";
            echo "<td>" . $user['role'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
