<?php
require_once __DIR__ . '/../../../controllers/ReportController.php';
require_once __DIR__ . '/../../../models/Product.php';

$reportController = new ReportController();
$productModel = new Product();

// Obtener datos para el reporte
$topProducts = $reportController->getTopProducts(20);
$lowStockProducts = $productModel->getLowStock();
$inventorySummary = $reportController->getInventorySummary();

$page_title = 'Reporte de Productos';

include_once __DIR__ . '/../../../includes/header.php';
?>

<div class="admin-wrapper">
    <?php include_once __DIR__ . '/../sidebar.php'; ?>

    <main class="main-content">
        <div class="top-bar">
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="page-title">
                <h1>Reporte de Productos</h1>
            </div>
            <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?>
                </div>
            </div>
        </div>

        <div class="content-area">
            <!-- Tarjetas de resumen -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $inventorySummary['total_products'] ?? 0; ?></h3>
                        <p>Total Productos</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $inventorySummary['low_stock_products'] ?? 0; ?></h3>
                        <p>Stock Bajo</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-info">
                        <h3>RD$ <?php echo number_format($inventorySummary['total_value'] ?? 0, 2); ?></h3>
                        <p>Valor Inventario</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count($topProducts); ?></h3>
                        <p>Productos más Vendidos</p>
                    </div>
                </div>
            </div>

            <!-- Productos más vendidos -->
            <div class="data-card">
                <h3><i class="fas fa-chart-line"></i> Top 20 Productos Más Vendidos</h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Precio</th>
                                <th>Cantidad Vendida</th>
                                <th>Total Vendido</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($topProducts)): ?>
                                <tr>
                                    <td colspan="5" class="text-center">No hay datos de ventas aún</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($topProducts as $product): ?>
                                    <tr>
                                        <td><?php echo $product['code']; ?></td>
                                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                                        <td>RD$ <?php echo number_format($product['price'], 2); ?></td>
                                        <td><?php echo $product['total_quantity']; ?></td>
                                        <td>RD$ <?php echo number_format($product['total_amount'], 2); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Productos con Stock Bajo -->
            <div class="data-card">
                <h3><i class="fas fa-exclamation-triangle"></i> Productos con Stock Bajo</h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Stock Actual</th>
                                <th>Stock Mínimo</th>
                                <th>Faltante</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($lowStockProducts)): ?>
                                <tr>
                                    <td colspan="6" class="text-center">No hay productos con stock bajo</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($lowStockProducts as $product): ?>
                                    <tr>
                                        <td><?php echo $product['code']; ?></td>
                                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                                        <td class="stock-low"><?php echo $product['stock']; ?></td>
                                        <td><?php echo $product['min_stock']; ?></td>
                                        <td><?php echo $product['min_stock'] - $product['stock']; ?></td>
                                        <td class="actions">
                                            <a href="../products/edit.php?id=<?php echo $product['id']; ?>" class="btn-icon btn-edit" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button onclick="updateStock(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>')"
                                                class="btn-icon btn-stock" title="Actualizar Stock">
                                                <i class="fas fa-boxes"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Todos los productos -->
            <div class="data-card">
                <h3><i class="fas fa-list"></i> Listado Completo de Productos</h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $allProducts = $productModel->getAll(1, 1000);
                            foreach ($allProducts as $product):
                            ?>
                                <tr>
                                    <td><?php echo $product['code']; ?></td>
                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                    <td><?php echo $product['category_name'] ?? 'Sin categoría'; ?></td>
                                    <td>RD$ <?php echo number_format($product['price'], 2); ?></td>
                                    <td class="<?php echo $product['stock'] <= $product['min_stock'] ? 'stock-low' : ''; ?>">
                                        <?php echo $product['stock']; ?>
                                    </td>
                                    <td>
                                        <span class="badge <?php echo $product['is_active'] ? 'badge-success' : 'badge-danger'; ?>">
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

<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }

    .stat-icon.blue {
        background: #eff6ff;
        color: #3b82f6;
    }

    .stat-icon.orange {
        background: #fff7ed;
        color: #f59e0b;
    }

    .stat-icon.green {
        background: #ecfdf5;
        color: #10b981;
    }

    .stat-icon.purple {
        background: #f5f3ff;
        color: #8b5cf6;
    }

    .stat-info h3 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #1e293b;
    }

    .stat-info p {
        color: #64748b;
        font-size: 14px;
    }

    .data-card {
        background: white;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .data-card h3 {
        margin-bottom: 20px;
        color: #1e293b;
        font-size: 18px;
    }

    .data-card h3 i {
        margin-right: 10px;
        color: #3b82f6;
    }

    .table-responsive {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table th,
    .data-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .data-table th {
        background: #f8fafc;
        font-weight: 600;
        color: #1e293b;
    }

    .data-table tr:hover {
        background: #f8fafc;
    }

    .stock-low {
        color: #ef4444;
        font-weight: bold;
    }

    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
        display: inline-block;
    }

    .badge-success {
        background: #d1fae5;
        color: #065f46;
    }

    .badge-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    .actions {
        display: flex;
        gap: 8px;
    }

    .btn-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s;
        border: none;
        cursor: pointer;
    }

    .btn-edit {
        background: #3b82f6;
        color: white;
    }

    .btn-edit:hover {
        background: #2563eb;
    }

    .btn-stock {
        background: #f59e0b;
        color: white;
    }

    .btn-stock:hover {
        background: #d97706;
    }

    .text-center {
        text-align: center;
    }
</style>

<script>
    function updateStock(productId, productName) {
        const quantity = prompt(`Actualizar stock para "${productName}"\nIngrese la cantidad (positivo para entrada, negativo para salida):`);

        if (quantity !== null && !isNaN(quantity) && quantity !== '') {
            fetch('../../../api/products_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'update_stock',
                        id: productId,
                        quantity: parseInt(quantity),
                        reason: 'Ajuste manual desde reporte'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Stock actualizado exitosamente');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    alert('Error al actualizar el stock');
                });
        }
    }

    // Toggle sidebar
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');

    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    }
</script>

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>