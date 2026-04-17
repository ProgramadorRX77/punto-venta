<?php
ob_start();

require_once __DIR__ . '/../../config/session.php';

// Verificar autenticación
if (!SessionManager::isAuthenticated()) {
    header('Location: /practicas/punto-venta/views/login/index.php');
    exit();
}

$page_title = 'Panel de Vendedor';

include_once __DIR__ . '/../../includes/header.php';
?>

<div class="dashboard-container">
    <div class="dashboard-header">
        <h1>Panel de Vendedor</h1>
        <div class="user-menu">
            <span>Bienvenido, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
            <!-- CORREGIDO: Link a logout.php -->
            <a href="/practicas/punto-venta/logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
            </a>
        </div>
    </div>

    <p>Email: <?php echo htmlspecialchars($_SESSION['user_email']); ?></p>

    <div class="menu-grid">
        <a href="pos/index.php" class="menu-card">
            <i class="fas fa-shopping-cart"></i>
            <h3>Punto de Venta</h3>
            <p>Realizar ventas</p>
        </a>
        <a href="clients/index.php" class="menu-card">
            <i class="fas fa-users"></i>
            <h3>Clientes</h3>
            <p>Gestionar clientes</p>
        </a>
    </div>
</div>

<style>
    .dashboard-container {
        padding: 40px;
        max-width: 1200px;
        margin: 0 auto;
    }

    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .dashboard-header h1 {
        color: #2c3e50;
    }

    .user-menu {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .btn-logout {
        background: #e74c3c;
        color: white;
        padding: 8px 16px;
        text-decoration: none;
        border-radius: 5px;
        transition: background 0.3s;
    }

    .btn-logout:hover {
        background: #c0392b;
    }

    .menu-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin: 30px 0;
    }

    .menu-card {
        background: white;
        padding: 30px;
        border-radius: 10px;
        text-align: center;
        text-decoration: none;
        color: #2c3e50;
        transition: all 0.3s;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .menu-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .menu-card i {
        font-size: 48px;
        color: #27ae60;
        margin-bottom: 15px;
    }

    .menu-card h3 {
        margin-bottom: 10px;
    }

    .menu-card p {
        color: #7f8c8d;
        font-size: 14px;
    }
</style>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>

<?php ob_end_flush(); ?>