<?php

/**
 * Sidebar Moderno Estilo Panel Profesional
 */
?>

<aside class="sidebar">
    <!-- Logo -->
    <div class="sidebar-logo">
        <div class="logo-icon">
            <i class="fas fa-tools"></i>
        </div>
        <div class="logo-info">
            <h2>Ferretería Pro</h2>
            <span>Sistema de Gestión</span>
        </div>
    </div>

    <!-- Perfil de Usuario -->
    <div class="sidebar-profile">
        <div class="profile-avatar">
            <span><?php echo strtoupper(substr($_SESSION['full_name'] ?? 'A', 0, 1)); ?></span>
            <div class="profile-status"></div>
        </div>
        <div class="profile-info">
            <h4><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Administrador'); ?></h4>
            <p>Administrador</p>
        </div>
    </div>

    <!-- Menú de Navegación -->
    <nav class="sidebar-menu">
        <div class="menu-item">
            <a href="/practicas/ferreteria/views/admin/dashboard.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <div class="menu-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="menu-text">
                    <span>Dashboard</span>
                </div>
            </a>
        </div>

        <div class="menu-divider"></div>

        <div class="menu-section">
            <div class="menu-section-title">VENTAS</div>

            <div class="menu-item">
                <a href="/practicas/ferreteria/views/admin/clients/index.php"
                    class="<?php echo strpos($_SERVER['PHP_SELF'], 'clients') !== false ? 'active' : ''; ?>">
                    <div class="menu-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="menu-text">
                        <span>Clientes</span>
                    </div>
                </a>
            </div>

            <div class="menu-item">
                <a href="/practicas/ferreteria/views/admin/sales/index.php"
                    class="<?php echo strpos($_SERVER['PHP_SELF'], 'sales') !== false ? 'active' : ''; ?>">
                    <div class="menu-icon">
                        <i class="fas fa-chart-simple"></i>
                    </div>
                    <div class="menu-text">
                        <span>Ventas</span>
                    </div>
                </a>
            </div>

            <div class="menu-item">
                <a href="/practicas/ferreteria/views/user/pos/index.php"
                    class="<?php echo strpos($_SERVER['PHP_SELF'], 'pos') !== false ? 'active' : ''; ?>">
                    <div class="menu-icon">
                        <i class="fas fa-cash-register"></i>
                    </div>
                    <div class="menu-text">
                        <span>Punto de Venta</span>
                    </div>
                </a>
            </div>
        </div>

        <div class="menu-section">
            <div class="menu-section-title">INVENTARIO</div>

            <div class="menu-item">
                <a href="/practicas/ferreteria/views/admin/products/index.php"
                    class="<?php echo strpos($_SERVER['PHP_SELF'], 'products') !== false ? 'active' : ''; ?>">
                    <div class="menu-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="menu-text">
                        <span>Productos</span>
                    </div>
                </a>
            </div>

            <div class="menu-item">
                <a href="/practicas/ferreteria/views/admin/providers/index.php"
                    class="<?php echo strpos($_SERVER['PHP_SELF'], 'providers') !== false ? 'active' : ''; ?>">
                    <div class="menu-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div class="menu-text">
                        <span>Proveedores</span>
                    </div>
                </a>
            </div>

            <div class="menu-item">
                <a href="/practicas/ferreteria/views/admin/inventory/index.php"
                    class="<?php echo strpos($_SERVER['PHP_SELF'], 'inventory') !== false ? 'active' : ''; ?>">
                    <div class="menu-icon">
                        <i class="fas fa-warehouse"></i>
                    </div>
                    <div class="menu-text">
                        <span>Inventario</span>
                    </div>
                </a>
            </div>
        </div>

        <div class="menu-section">
            <div class="menu-section-title">REPORTES</div>

            <div class="menu-item">
                <a href="/practicas/ferreteria/views/admin/reports/index.php"
                    class="<?php echo strpos($_SERVER['PHP_SELF'], 'reports') !== false ? 'active' : ''; ?>">
                    <div class="menu-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="menu-text">
                        <span>Reportes</span>
                    </div>
                </a>
            </div>

            <div class="menu-item">
                <a href="/practicas/ferreteria/views/admin/cash/index.php"
                    class="<?php echo strpos($_SERVER['PHP_SELF'], 'cash') !== false ? 'active' : ''; ?>">
                    <div class="menu-icon">
                        <i class="fas fa-cash-register"></i>
                    </div>
                    <div class="menu-text">
                        <span>Caja</span>
                    </div>
                </a>
            </div>
        </div>

        <div class="menu-section">
            <div class="menu-section-title">SISTEMA</div>

            <div class="menu-item">
                <a href="/practicas/ferreteria/views/admin/backup/index.php"
                    class="<?php echo strpos($_SERVER['PHP_SELF'], 'backup') !== false ? 'active' : ''; ?>">
                    <div class="menu-icon">
                        <i class="fas fa-database"></i>
                    </div>
                    <div class="menu-text">
                        <span>Backups</span>
                    </div>
                </a>
            </div>
        </div>

        <div class="menu-divider"></div>

        <div class="menu-item">
            <a href="/practicas/ferreteria/logout.php" class="logout">
                <div class="menu-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <div class="menu-text">
                    <span>Cerrar Sesión</span>
                </div>
            </a>
        </div>
    </nav>
</aside>

<style>
    /* ============================================
   SIDEBAR MODERNO ESTILO PANEL
   ============================================ */

    .sidebar {
        width: 280px;
        background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        overflow-y: auto;
        transition: all 0.3s ease;
        z-index: 1000;
    }

    /* Scrollbar personalizado */
    .sidebar::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar::-webkit-scrollbar-track {
        background: #1e293b;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: #3b82f6;
        border-radius: 10px;
    }

    /* Logo */
    .sidebar-logo {
        padding: 24px 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .logo-icon {
        width: 42px;
        height: 42px;
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .logo-icon i {
        font-size: 22px;
        color: white;
    }

    .logo-info h2 {
        font-size: 16px;
        font-weight: 700;
        color: white;
        margin: 0 0 2px 0;
    }

    .logo-info span {
        font-size: 10px;
        color: #64748b;
    }

    /* Perfil */
    .sidebar-profile {
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .profile-avatar {
        position: relative;
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #3b82f6, #8b5cf6);
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .profile-avatar span {
        font-size: 18px;
        font-weight: 600;
        color: white;
    }

    .profile-status {
        position: absolute;
        bottom: 2px;
        right: 2px;
        width: 12px;
        height: 12px;
        background: #10b981;
        border-radius: 50%;
        border: 2px solid #1e293b;
    }

    .profile-info h4 {
        font-size: 14px;
        font-weight: 600;
        color: white;
        margin: 0 0 4px 0;
    }

    .profile-info p {
        font-size: 11px;
        color: #3b82f6;
        margin: 0;
    }

    /* Menú */
    .sidebar-menu {
        padding: 16px 12px;
    }

    .menu-section {
        margin-bottom: 20px;
    }

    .menu-section-title {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #475569;
        padding: 0 12px;
        margin-bottom: 12px;
    }

    .menu-divider {
        height: 1px;
        background: rgba(255, 255, 255, 0.08);
        margin: 16px 12px;
    }

    .menu-item {
        margin-bottom: 4px;
    }

    .menu-item a {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 10px 12px;
        border-radius: 12px;
        text-decoration: none;
        transition: all 0.2s ease;
    }

    .menu-icon {
        width: 32px;
        height: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        transition: all 0.2s ease;
    }

    .menu-icon i {
        font-size: 18px;
        color: #64748b;
        transition: all 0.2s ease;
    }

    .menu-text span {
        font-size: 14px;
        font-weight: 500;
        color: #94a3b8;
        transition: all 0.2s ease;
    }

    /* Hover effect */
    .menu-item a:hover {
        background: rgba(59, 130, 246, 0.1);
    }

    .menu-item a:hover .menu-icon {
        background: rgba(59, 130, 246, 0.15);
    }

    .menu-item a:hover .menu-icon i {
        color: #3b82f6;
    }

    .menu-item a:hover .menu-text span {
        color: white;
    }

    /* Active effect */
    .menu-item a.active {
        background: rgba(59, 130, 246, 0.15);
    }

    .menu-item a.active .menu-icon {
        background: #3b82f6;
    }

    .menu-item a.active .menu-icon i {
        color: white;
    }

    .menu-item a.active .menu-text span {
        color: white;
        font-weight: 600;
    }

    /* Logout */
    .menu-item a.logout {
        margin-top: 8px;
    }

    .menu-item a.logout .menu-icon i {
        color: #f87171;
    }

    .menu-item a.logout .menu-text span {
        color: #f87171;
    }

    .menu-item a.logout:hover {
        background: rgba(248, 113, 113, 0.1);
    }

    .menu-item a.logout:hover .menu-icon i,
    .menu-item a.logout:hover .menu-text span {
        color: #f87171;
    }

    /* Main content */
    .main-content {
        margin-left: 280px;
        min-height: 100vh;
        background: #f1f5f9;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
            width: 280px;
        }

        .sidebar.active {
            transform: translateX(0);
        }

        .main-content {
            margin-left: 0;
        }
    }
</style>

<script>
    // Toggle sidebar en móvil
    document.addEventListener('DOMContentLoaded', function() {
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');

        if (menuToggle) {
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('active');
            });
        }
    });
</script>