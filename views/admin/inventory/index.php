<?php
require_once __DIR__ . '/../../../controllers/ProductController.php';
require_once __DIR__ . '/../../../models/Product.php';

$productController = new ProductController();
$productModel = new Product();

// Obtener productos con stock bajo
$lowStockProducts = $productModel->getLowStock();
$totalProducts = $productModel->getTotalCount();
$inventorySummary = $productModel->getInventorySummary();

$page_title = 'Gestión de Inventario';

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
                <h1>Gestión de Inventario</h1>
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
                        <h3><?php echo $totalProducts; ?></h3>
                        <p>Total Productos</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo count($lowStockProducts); ?></h3>
                        <p>Stock Bajo</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $inventorySummary['total_value'] ?? 0; ?></h3>
                        <p>Valor Inventario</p>
                    </div>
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
                                            <a href="../products/edit.php?id=<?php echo $product['id']; ?>" class="btn-icon btn-edit" title="Editar Producto">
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
                <h3><i class="fas fa-list"></i> Todos los Productos</h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Stock Mínimo</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $allProducts = $productModel->getAll(1, 100);
                            foreach ($allProducts as $product):
                            ?>
                                <tr>
                                    <td><?php echo $product['code']; ?></td>
                                    <td><?php echo htmlspecialchars($product['name']); ?></td>
                                    <td>RD$ <?php echo number_format($product['price'], 2); ?></td>
                                    <td class="<?php echo $product['stock'] <= $product['min_stock'] ? 'stock-low' : ''; ?>">
                                        <?php echo $product['stock']; ?>
                                    </td>
                                    <td><?php echo $product['min_stock']; ?></td>
                                    <td>
                                        <span class="badge <?php echo $product['is_active'] ? 'badge-success' : 'badge-danger'; ?>">
                                            <?php echo $product['is_active'] ? 'Activo' : 'Inactivo'; ?>
                                        </span>
                                    </td>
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
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<!-- Modal para actualizar stock -->
<div id="stockModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Actualizar Stock</h3>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <p>Producto: <strong id="productName"></strong></p>
            <input type="hidden" id="productId">
            <div class="form-group">
                <label for="quantity">Cantidad:</label>
                <input type="number" id="quantity" class="form-control" required>
                <small>Usar positivo para entrada, negativo para salida</small>
            </div>
            <div class="form-group">
                <label for="reason">Motivo:</label>
                <textarea id="reason" class="form-control" rows="3" placeholder="Ej: Compra a proveedor, ajuste de inventario, etc."></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancel">Cancelar</button>
            <button type="button" class="btn-save" onclick="saveStock()">Guardar</button>
        </div>
    </div>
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
        border-radius: 12px;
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
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
    }

    .stat-icon.orange {
        background: rgba(245, 158, 11, 0.1);
        color: #f59e0b;
    }

    .stat-icon.green {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
    }

    .stat-info h3 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .stat-info p {
        color: #64748b;
        font-size: 14px;
    }

    .data-card {
        background: white;
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .data-card h3 {
        margin-bottom: 20px;
        color: #1e293b;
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

    .stock-low {
        color: #ef4444;
        font-weight: bold;
    }

    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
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

    .modal {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 1000;
        align-items: center;
        justify-content: center;
    }

    .modal-content {
        background: white;
        border-radius: 16px;
        width: 500px;
        max-width: 90%;
    }

    .modal-header {
        padding: 20px;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-body {
        padding: 20px;
    }

    .modal-footer {
        padding: 20px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
    }

    .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
    }

    .btn-cancel {
        background: #64748b;
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }

    .btn-save {
        background: #10b981;
        color: white;
        padding: 8px 16px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
    }

    .text-center {
        text-align: center;
    }

    .close {
        font-size: 24px;
        cursor: pointer;
        color: #64748b;
    }

    .close:hover {
        color: #ef4444;
    }
</style>

<script>
    function updateStock(productId, productName) {
        document.getElementById('productId').value = productId;
        document.getElementById('productName').innerText = productName;
        document.getElementById('quantity').value = '';
        document.getElementById('reason').value = '';
        document.getElementById('stockModal').style.display = 'flex';
    }

    function saveStock() {
        const productId = document.getElementById('productId').value;
        const quantity = document.getElementById('quantity').value;
        const reason = document.getElementById('reason').value;

        if (!quantity) {
            alert('Por favor ingrese la cantidad');
            return;
        }

        fetch('../../../api/products_api.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: 'update_stock',
                    id: productId,
                    quantity: parseInt(quantity),
                    reason: reason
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

    // Cerrar modal
    document.querySelectorAll('.close, .btn-cancel').forEach(el => {
        el.onclick = function() {
            document.getElementById('stockModal').style.display = 'none';
        }
    });

    window.onclick = function(event) {
        if (event.target == document.getElementById('stockModal')) {
            document.getElementById('stockModal').style.display = 'none';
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