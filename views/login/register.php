<?php
require_once __DIR__ . '/../../config/session.php';

// Si ya está logueado, redirigir
if (SessionManager::isAuthenticated()) {
    if (SessionManager::isAdmin()) {
        header('Location: /practicas/punto-venta/views/admin/dashboard.php');
    } else {
        header('Location: /practicas/punto-venta/views/user/dashboard.php');
    }
    exit();
}

$errors = [];
$success = '';
$form_data = [];

// Procesar registro
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    require_once __DIR__ . '/../../controllers/AuthController.php';

    $auth = new AuthController();
    $result = $auth->register($_POST);

    if ($result['success']) {
        $success = $result['message'];
        $form_data = [];
    } else {
        $errors = $result['errors'];
        $form_data = $_POST;
    }
}
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - Sistema Ferretería</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 550px;
        }

        .register-box {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .register-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 30px;
        }

        .logo-icon {
            font-size: 50px;
            margin-bottom: 10px;
        }

        .register-header h1 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .register-header p {
            font-size: 13px;
            opacity: 0.9;
        }

        .register-form {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 500;
            font-size: 13px;
        }

        .form-group label i {
            margin-right: 8px;
            color: #667eea;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 14px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-group small {
            display: block;
            margin-top: 5px;
            font-size: 11px;
            color: #7f8c8d;
        }

        .alert {
            margin: 20px 30px;
            padding: 12px 15px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-error {
            background: #fee;
            color: #e74c3c;
            border-left: 4px solid #e74c3c;
        }

        .alert-success {
            background: #e8f5e9;
            color: #27ae60;
            border-left: 4px solid #27ae60;
        }

        .alert ul {
            margin-left: 20px;
        }

        .btn-register {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease;
        }

        .btn-register:hover {
            transform: translateY(-2px);
        }

        .register-footer {
            text-align: center;
            padding: 20px;
            border-top: 1px solid #e1e5e9;
            background: #f8f9fa;
        }

        .register-footer a {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
        }

        .register-footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .register-form {
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <div class="register-container">
        <div class="register-box">
            <div class="register-header">
                <i class="fas fa-user-plus logo-icon"></i>
                <h1>Crear Cuenta</h1>
                <p>Regístrate para acceder al sistema</p>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success; ?>
                    <br>
                    <a href="index.php" style="color: #27ae60;">Ir al inicio de sesión</a>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <ul>
                        <?php foreach ($errors as $error): ?>
                            <li><?php echo $error; ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="register-form">
                <input type="hidden" name="action" value="register">

                <div class="form-group">
                    <label for="username">
                        <i class="fas fa-user"></i>
                        Nombre de Usuario *
                    </label>
                    <input type="text" id="username" name="username"
                        value="<?php echo htmlspecialchars($form_data['username'] ?? ''); ?>"
                        placeholder="Ej: juan_perez" required>
                    <small>Mínimo 3 caracteres, solo letras, números y guión bajo</small>
                </div>

                <div class="form-group">
                    <label for="email">
                        <i class="fas fa-envelope"></i>
                        Email *
                    </label>
                    <input type="email" id="email" name="email"
                        value="<?php echo htmlspecialchars($form_data['email'] ?? ''); ?>"
                        placeholder="ejemplo@correo.com" required>
                </div>

                <div class="form-group">
                    <label for="full_name">
                        <i class="fas fa-id-card"></i>
                        Nombre Completo *
                    </label>
                    <input type="text" id="full_name" name="full_name"
                        value="<?php echo htmlspecialchars($form_data['full_name'] ?? ''); ?>"
                        placeholder="Juan Pérez Martínez" required>
                </div>

                <div class="form-group">
                    <label for="role">
                        <i class="fas fa-briefcase"></i>
                        Tipo de Cuenta *
                    </label>
                    <select id="role" name="role" required>
                        <option value="">Selecciona un tipo</option>
                        <option value="user"
                            <?php echo (isset($form_data['role']) && $form_data['role'] === 'user') ? 'selected' : ''; ?>>
                            Usuario - Vendedor
                        </option>
                        <option value="admin"
                            <?php echo (isset($form_data['role']) && $form_data['role'] === 'admin') ? 'selected' : ''; ?>>
                            Administrador
                        </option>
                    </select>
                    <small>Los administradores tienen acceso completo al sistema</small>
                </div>

                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i>
                        Contraseña *
                    </label>
                    <input type="password" id="password" name="password" placeholder="Mínimo 6 caracteres" required>
                </div>

                <div class="form-group">
                    <label for="confirm_password">
                        <i class="fas fa-lock"></i>
                        Confirmar Contraseña *
                    </label>
                    <input type="password" id="confirm_password" name="confirm_password"
                        placeholder="Repite tu contraseña" required>
                </div>

                <button type="submit" class="btn-register">
                    <i class="fas fa-user-plus"></i> Registrarse
                </button>
            </form>

            <div class="register-footer">
                <p>¿Ya tienes una cuenta? <a href="index.php">Inicia sesión aquí</a></p>
            </div>
        </div>
    </div>
</body>

</html>