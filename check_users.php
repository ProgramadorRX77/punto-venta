<?php
require_once 'config/database.php';

echo "<h1>Verificando Usuarios en la Base de Datos</h1>";

try {
    $db = new Database();
    $conn = $db->getConnection();

    $query = "SELECT id, username, full_name, role FROM users";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($users) > 0) {
        echo "<h2>Usuarios encontrados:</h2>";
        echo "<table border='1' cellpadding='8'>";
        echo "<tr><th>ID</th><th>Username</th><th>Nombre</th><th>Rol</th></tr>";
        foreach ($users as $user) {
            echo "处";
            echo "<td>" . $user['id'] . "</td>";
            echo "<td>" . $user['username'] . "</td>";
            echo "<td>" . $user['full_name'] . "</td>";
            echo "<td>" . $user['role'] . "</td>";
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p style='color:red'>❌ No hay usuarios en la base de datos. Debes crear al menos un administrador.</p>";

        // Crear usuario administrador
        $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
        $insert = "INSERT INTO users (username, password, email, full_name, role, is_active) 
                   VALUES ('admin', :password, 'admin@ferreteria.com', 'Administrador', 'admin', 1)";
        $stmt = $conn->prepare($insert);
        $stmt->bindParam(':password', $password_hash);
        $stmt->execute();

        echo "<p style='color:green'>✅ Usuario administrador creado. ID: " . $conn->lastInsertId() . "</p>";
    }
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
