<?php
session_start();

echo "<h1>Prueba de Login Simple</h1>";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // CORREGIR LA RUTA
    require_once __DIR__ . '/config/database.php';

    $db = new Database();
    $conn = $db->getConnection();

    $query = "SELECT id, username, password, email, full_name, role, is_active 
              FROM users 
              WHERE (username = :username_param OR email = :email_param) AND is_active = 1";

    $stmt = $conn->prepare($query);
    $stmt->bindParam(':username_param', $username);
    $stmt->bindParam(':email_param', $username);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_role'] = $user['role'];

            echo "<div style='color: green; padding: 10px; border: 1px solid green; margin: 10px 0;'>";
            echo "✅ Login exitoso!<br>";
            echo "Bienvenido: " . $user['full_name'] . "<br>";
            echo "Rol: " . $user['role'] . "<br>";
            echo "</div>";

            echo "<a href='views/admin/dashboard.php'>Ir al Dashboard</a>";
            exit();
        } else {
            echo "<div style='color: red; padding: 10px; border: 1px solid red; margin: 10px 0;'>❌ Contraseña incorrecta</div>";
        }
    } else {
        echo "<div style='color: red; padding: 10px; border: 1px solid red; margin: 10px 0;'>❌ Usuario no encontrado o inactivo</div>";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login Simple</title>
    <style>
        body {
            font-family: Arial;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f0f0f0;
            margin: 0;
        }

        .login-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #229954;
        }

        .info {
            margin-top: 15px;
            font-size: 12px;
            color: #666;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="login-box">
        <h2>Login de Prueba</h2>
        <form method="POST">
            <input type="text" name="username" placeholder="Usuario" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <button type="submit">Iniciar Sesión</button>
        </form>
        <div class="info">
            Usuario: admin01<br>
            Contraseña: admin123
        </div>
    </div>
</body>

</html>