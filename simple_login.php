<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Simular login exitoso
    $_SESSION['user_id'] = 1;
    $_SESSION['username'] = 'admin01';
    $_SESSION['full_name'] = 'Administrador';
    $_SESSION['user_email'] = 'admin@ferreteria.com';
    $_SESSION['user_role'] = 'admin';

    header('Location: /practicas/ferreteria/views/admin/dashboard.php');
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login Simplificado</title>
    <style>
        body {
            font-family: Arial;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background: #f0f0f0;
        }

        .login-box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 300px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #27ae60;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="login-box">
        <h2>Login Simplificado</h2>
        <p>Este login simula el acceso para probar la redirección</p>
        <form method="POST">
            <input type="text" name="username" placeholder="Usuario (cualquier valor)" required>
            <input type="password" name="password" placeholder="Contraseña (cualquier valor)" required>
            <button type="submit">Iniciar Sesión</button>
        </form>
    </div>
</body>

</html>