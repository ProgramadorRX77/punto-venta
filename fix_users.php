<?php
require_once 'config/database.php';

echo "<h1>Verificación y Creación de Usuarios</h1>";

$db = new Database();
$conn = $db->getConnection();

// Verificar usuarios existentes
$query = "SELECT id, username, full_name, role FROM users";
$stmt = $conn->prepare($query);
$stmt->execute();
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>Usuarios actuales en la base de datos:</h2>";
if (count($users) > 0) {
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
    echo "❌ No hay usuarios en la base de datos<br>";
}

// Crear usuario si no existe
$query = "SELECT COUNT(*) as total FROM users";
$stmt = $conn->prepare($query);
$stmt->execute();
$result = $stmt->fetch(PDO::FETCH_ASSOC);

if ($result['total'] == 0) {
    echo "<h2>Creando usuario administrador...</h2>";
    $password = password_hash('admin123', PASSWORD_DEFAULT);
    $query = "INSERT INTO users (username, password, email, full_name, role, is_active) 
              VALUES ('admin', :password, 'admin@ferreteria.com', 'Administrador', 'admin', 1)";

    $stmt = $conn->prepare($query);
    $stmt->bindParam(':password', $password);

    if ($stmt->execute()) {
        echo "✅ Usuario creado<br>";
    } else {
        echo "❌ Error al crear usuario<br>";
    }
}

// Obtener el ID del primer usuario administrador
$query = "SELECT TOP 1 id FROM users WHERE role = 'admin'";
$stmt = $conn->prepare($query);
$stmt->execute();
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if ($admin) {
    echo "<h2>ID del administrador: " . $admin['id'] . "</h2>";

    // Actualizar la sesión con este ID
    session_start();
    $_SESSION['user_id'] = $admin['id'];
    $_SESSION['username'] = 'admin';
    $_SESSION['full_name'] = 'Administrador';
    $_SESSION['user_role'] = 'admin';

    echo "✅ Sesión actualizada con user_id: " . $admin['id'] . "<br>";
}

echo "<br><a href='views/user/pos/index.php'>Ir al Punto de Venta</a><br>";
echo "<a href='test_sale_direct.php'>Probar venta directa</a>";
