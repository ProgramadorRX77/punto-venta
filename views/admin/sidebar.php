<?php

/**
 * Sidebar del panel de administración - Versión Colapsable
 */
?>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="logo">
            <i class="fas fa-cash-register"></i>
            <div class="logo-text">
                <h3>Punto de Venta</h3>
                <span>Sistema de Gestión</span>
            </div>
        </div>
        <button class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-chevron-left"></i>
        </button>
    </div>

    <div class="sidebar-user">
        <div class="user-avatar-sm">
            <?php echo strtoupper(substr($_SESSION['full_name'] ?? 'U', 0, 1)); ?>
        </div>
        <div class="user-info-sm">
            <div class="user-name-sm"><?php echo htmlspecialchars($_SESSION['full_name'] ?? 'Usuario'); ?></div>
            <div class="user-role-sm">Administrador</div>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-section-title">
                <i class="fas fa-chart-pie"></i>
                <span>Principal</span>
            </div>
            <a href="/practicas/punto-venta/views/admin/dashboard.php"
                class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                <i class="fas fa-chart-line"></i>
                <span>Dashboard</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">
                <i class="fas fa-store"></i>
                <span>Ventas</span>
            </div>
            <a href="/practicas/punto-venta/views/admin/clients/index.php"
                class="<?php echo strpos($_SERVER['PHP_SELF'], 'clients') !== false ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>Clientes</span>
            </a>
            <a href="/practicas/punto-venta/views/admin/sales/index.php"
                class="<?php echo strpos($_SERVER['PHP_SELF'], 'sales') !== false ? 'active' : ''; ?>">
                <i class="fas fa-chart-simple"></i>
                <span>Ventas</span>
            </a>
            <a href="/practicas/punto-venta/views/user/pos/index.php"
                class="<?php echo strpos($_SERVER['PHP_SELF'], 'pos') !== false ? 'active' : ''; ?>">
                <i class="fas fa-cash-register"></i>
                <span>Punto de Venta</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">
                <i class="fas fa-boxes"></i>
                <span>Inventario</span>
            </div>
            <a href="/practicas/punto-venta/views/admin/products/index.php"
                class="<?php echo strpos($_SERVER['PHP_SELF'], 'products') !== false ? 'active' : ''; ?>">
                <i class="fas fa-box"></i>
                <span>Productos</span>
            </a>
            <a href="/practicas/punto-venta/views/admin/providers/index.php"
                class="<?php echo strpos($_SERVER['PHP_SELF'], 'providers') !== false ? 'active' : ''; ?>">
                <i class="fas fa-truck"></i>
                <span>Proveedores</span>
            </a>
            <a href="/practicas/punto-venta/views/admin/inventory/index.php"
                class="<?php echo strpos($_SERVER['PHP_SELF'], 'inventory') !== false ? 'active' : ''; ?>">
                <i class="fas fa-warehouse"></i>
                <span>Inventario</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">
                <i class="fas fa-chart-bar"></i>
                <span>Reportes</span>
            </div>
            <a href="/practicas/punto-venta/views/admin/reports/index.php"
                class="<?php echo strpos($_SERVER['PHP_SELF'], 'reports') !== false ? 'active' : ''; ?>">
                <i class="fas fa-file-alt"></i>
                <span>Reportes</span>
            </a>
            <a href="/practicas/punto-venta/views/admin/cash/index.php"
                class="<?php echo strpos($_SERVER['PHP_SELF'], 'cash') !== false ? 'active' : ''; ?>">
                <i class="fas fa-cash-register"></i>
                <span>Caja</span>
            </a>
        </div>

        <div class="nav-section">
            <div class="nav-section-title">
                <i class="fas fa-cog"></i>
                <span>Sistema</span>
            </div>
            <a href="/practicas/punto-venta/views/admin/backup/index.php"
                class="<?php echo strpos($_SERVER['PHP_SELF'], 'backup') !== false ? 'active' : ''; ?>">
                <i class="fas fa-database"></i>
                <span>Backups</span>
            </a>
            <a href="/practicas/punto-venta/logout.php" class="logout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Cerrar Sesión</span>
            </a>
        </div>
    </nav>
</aside>

<style>
    /* ============================================
   SIDEBAR COLAPSABLE
   ============================================ */

    .sidebar {
        width: 280px;
        background: linear-gradient(180deg, #0f172a 0%, #1e293b 100%);
        color: #e2e8f0;
        position: fixed;
        height: 100vh;
        overflow-y: auto;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1000;
        box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
    }

    /* Sidebar colapsado */
    .sidebar.collapsed {
        width: 80px;
    }

    .sidebar.collapsed .logo-text,
    .sidebar.collapsed .user-info-sm,
    .sidebar.collapsed .nav-section-title span,
    .sidebar.collapsed .sidebar-nav a span {
        display: none;
    }

    .sidebar.collapsed .sidebar-nav a {
        justify-content: center;
        padding: 12px;
    }

    .sidebar.collapsed .sidebar-nav a i {
        margin: 0;
        font-size: 20px;
    }

    .sidebar.collapsed .user-avatar-sm {
        margin: 0 auto;
    }

    .sidebar.collapsed .sidebar-user {
        justify-content: center;
    }

    .sidebar.collapsed .sidebar-toggle i {
        transform: rotate(180deg);
    }

    .sidebar.collapsed .nav-section-title {
        justify-content: center;
    }

    .sidebar.collapsed .nav-section-title i {
        margin: 0;
    }

    /* Header del sidebar */
    .sidebar-header {
        padding: 20px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        position: relative;
    }

    .logo {
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s;
    }

    .logo i {
        font-size: 32px;
        color: #10b981;
    }

    .logo-text h3 {
        font-size: 18px;
        font-weight: 700;
        color: white;
        margin: 0;
        letter-spacing: 0.5px;
    }

    .logo-text span {
        font-size: 11px;
        color: #94a3b8;
        letter-spacing: 0.3px;
    }

    /* Botón de toggle */
    .sidebar-toggle {
        background: rgba(255, 255, 255, 0.1);
        border: none;
        color: white;
        width: 30px;
        height: 30px;
        border-radius: 8px;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s;
    }

    .sidebar-toggle:hover {
        background: rgba(16, 185, 129, 0.3);
    }

    .sidebar-toggle i {
        font-size: 14px;
        transition: transform 0.3s;
    }

    /* Perfil de usuario */
    .sidebar-user {
        padding: 0 16px 20px 16px;
        margin-bottom: 10px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        display: flex;
        align-items: center;
        gap: 12px;
        transition: all 0.3s;
    }

    .user-avatar-sm {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #10b981, #059669);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 16px;
        color: white;
        flex-shrink: 0;
    }

    .user-info-sm {
        flex: 1;
        overflow: hidden;
    }

    .user-name-sm {
        font-size: 14px;
        font-weight: 600;
        color: white;
        margin-bottom: 2px;
        white-space: nowrap;
    }

    .user-role-sm {
        font-size: 11px;
        color: #10b981;
        white-space: nowrap;
    }

    /* Navegación */
    .sidebar-nav {
        padding: 0 12px;
    }

    .nav-section {
        margin-bottom: 20px;
    }

    .nav-section-title {
        padding: 8px 12px;
        margin-bottom: 8px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #64748b;
        display: flex;
        align-items: center;
        gap: 8px;
        transition: all 0.3s;
        white-space: nowrap;
    }

    .nav-section-title i {
        font-size: 12px;
        flex-shrink: 0;
    }

    .sidebar-nav a {
        display: flex;
        align-items: center;
        padding: 10px 14px;
        margin: 4px 0;
        color: #cbd5e1;
        text-decoration: none;
        border-radius: 10px;
        transition: all 0.2s ease;
        font-size: 14px;
        font-weight: 500;
        gap: 12px;
        white-space: nowrap;
    }

    .sidebar-nav a i {
        width: 20px;
        font-size: 16px;
        text-align: center;
        flex-shrink: 0;
    }

    .sidebar-nav a span {
        flex: 1;
    }

    .sidebar-nav a:hover {
        background: rgba(16, 185, 129, 0.15);
        color: white;
    }

    .sidebar-nav a.active {
        background: linear-gradient(135deg, #10b981, #059669);
        color: white;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .sidebar-nav .logout {
        margin-top: 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.08);
        padding-top: 16px;
        margin-top: 16px;
        color: #f87171;
    }

    .sidebar-nav .logout:hover {
        background: rgba(248, 113, 113, 0.15);
        color: #f87171;
    }

    /* Main content ajustado */
    .main-content {
        margin-left: 280px;
        min-height: 100vh;
        background: #f1f5f9;
        transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .main-content.expanded {
        margin-left: 80px;
    }

    /* Top bar con botón de menú (para móvil) */
    .menu-toggle {
        display: none;
        background: none;
        border: none;
        font-size: 20px;
        cursor: pointer;
        color: #1e293b;
        padding: 8px;
        border-radius: 8px;
        transition: background 0.2s;
    }

    .menu-toggle:hover {
        background: #f1f5f9;
    }

    /* Tooltips para sidebar colapsado */
    .sidebar.collapsed .sidebar-nav a {
        position: relative;
    }

    .sidebar.collapsed .sidebar-nav a:hover::after {
        content: attr(data-tooltip);
        position: absolute;
        left: 70px;
        top: 50%;
        transform: translateY(-50%);
        background: #1e293b;
        color: white;
        padding: 6px 12px;
        border-radius: 6px;
        font-size: 12px;
        white-space: nowrap;
        z-index: 1001;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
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

        .sidebar.collapsed {
            transform: translateX(-100%);
        }

        .sidebar.collapsed.active {
            transform: translateX(0);
            width: 280px;
        }

        .sidebar.collapsed.active .logo-text,
        .sidebar.collapsed.active .user-info-sm,
        .sidebar.collapsed.active .nav-section-title span,
        .sidebar.collapsed.active .sidebar-nav a span {
            display: block;
        }

        .main-content,
        .main-content.expanded {
            margin-left: 0;
        }

        .menu-toggle {
            display: block;
        }

        .sidebar-toggle {
            display: none;
        }
    }

    /* Scrollbar personalizado */
    .sidebar::-webkit-scrollbar {
        width: 4px;
    }

    .sidebar::-webkit-scrollbar-track {
        background: #1e293b;
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: #10b981;
        border-radius: 4px;
    }
</style>

<script>
    // Toggle sidebar colapsable
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('sidebar');
        const sidebarToggle = document.getElementById('sidebarToggle');
        const mainContent = document.querySelector('.main-content');
        const menuToggle = document.getElementById('menuToggle');

        // Cargar estado guardado
        const isCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
        if (isCollapsed && window.innerWidth > 768) {
            sidebar.classList.add('collapsed');
            if (mainContent) mainContent.classList.add('expanded');
        }

        // Toggle sidebar (colapsar/expandir)
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                if (mainContent) mainContent.classList.toggle('expanded');

                // Guardar estado
                localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
            });
        }

        // Toggle sidebar móvil
        if (menuToggle) {
            menuToggle.addEventListener('click', function() {
                sidebar.classList.toggle('active');
            });
        }

        // Agregar tooltips a los enlaces cuando el sidebar está colapsado
        function addTooltips() {
            const links = document.querySelectorAll('.sidebar-nav a');
            links.forEach(link => {
                const span = link.querySelector('span');
                if (span) {
                    link.setAttribute('data-tooltip', span.textContent);
                }
            });
        }

        addTooltips();

        // Cerrar sidebar al hacer clic fuera en móvil
        document.addEventListener('click', function(event) {
            if (window.innerWidth <= 768) {
                if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });
    });
</script>