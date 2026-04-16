<?php
ob_start();

require_once __DIR__ . '/../../config/session.php';
require_once __DIR__ . '/../../models/Sale.php';
require_once __DIR__ . '/../../models/Product.php';

// Verificar autenticación
if (!SessionManager::isAuthenticated()) {
    header('Location: /practicas/punto-venta/views/login/index.php');
    exit();
}

$page_title = 'Dashboard';

include_once __DIR__ . '/../../includes/header.php';

// Obtener datos
$saleModel = new Sale();
$productModel = new Product();

$todaySales = $saleModel->getTodaySales();
$monthSales = $saleModel->getMonthSales();
$totalProducts = $productModel->getTotalCount();
$lowStock = count($productModel->getLowStock());
?>

<div class="admin-wrapper">
    <?php include_once __DIR__ . '/sidebar.php'; ?>

    <main class="main-content">

        <div class="dashboard-header">
            <h1><i class="fas fa-cash-register"></i> Panel de Control</h1>
            <!-- resto del contenido -->
        </div>

        <div class="top-bar">
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="page-title">
                <h1>Dashboard</h1>
            </div>
            <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?>
                </div>
            </div>
        </div>

        <div class="content-area">
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $todaySales['total'] ?? 0; ?></h3>
                        <p>Ventas de Hoy</p>
                        <small>RD$ <?php echo number_format($todaySales['amount'] ?? 0, 2); ?></small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $monthSales['total'] ?? 0; ?></h3>
                        <p>Ventas del Mes</p>
                        <small>RD$ <?php echo number_format($monthSales['amount'] ?? 0, 2); ?></small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $totalProducts; ?></h3>
                        <p>Productos Activos</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon red">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $lowStock; ?></h3>
                        <p>Stock Bajo</p>
                        <small>Requiere atención</small>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="data-card">
                <h3><i class="fas fa-bolt"></i> Acciones Rápidas</h3>
                <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                    <a href="products/create.php" class="btn-primary">
                        <i class="fas fa-plus"></i> Nuevo Producto
                    </a>
                    <a href="../user/pos/index.php" class="btn-primary" style="background: #2ecc71;">
                        <i class="fas fa-shopping-cart"></i> Nueva Venta
                    </a>
                    <a href="reports/index.php" class="btn-secondary">
                        <i class="fas fa-chart-bar"></i> Ver Reportes
                    </a>
                </div>
            </div>

            <!-- Recent Products -->
            <div class="data-card">
                <h3><i class="fas fa-clock"></i> Productos Recientes</h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $recentProducts = $productModel->getAll(1, 5);
                            foreach ($recentProducts as $product):
                            ?>
                                <tr>
                                    <td><?php echo $product['code']; ?></td>
                                    <td><?php echo $product['name']; ?></td>
                                    <td>RD$ <?php echo number_format($product['price'], 2); ?></td>
                                    <td>
                                        <span
                                            class="badge <?php echo $product['stock'] <= $product['min_stock'] ? 'badge-warning' : 'badge-success'; ?>">
                                            <?php echo $product['stock']; ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span
                                            class="badge <?php echo $product['is_active'] ? 'badge-success' : 'badge-danger'; ?>">
                                            <?php echo $product['is_active'] ? 'Activo' : 'Inactivo'; ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    // Toggle sidebar en móvil
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');

    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    }

    // Cerrar sidebar al hacer clic fuera en móvil
    document.addEventListener('click', function(event) {
        if (window.innerWidth <= 768) {
            if (!sidebar.contains(event.target) && !menuToggle.contains(event.target)) {
                sidebar.classList.remove('active');
            }
        }
    });
</script>

<?php include_once __DIR__ . '/../../includes/footer.php'; ?>
<?php ob_end_flush(); ?>