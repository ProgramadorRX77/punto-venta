<?php
require_once __DIR__ . '/../../../controllers/ProductController.php';

$productController = new ProductController();
$data = $productController->index();

$page_title = 'Gestión de Productos';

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
                <h1>Gestión de Productos</h1>
            </div>
            <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?>
                </div>
            </div>
        </div>

        <div class="content-area">
            <div class="data-card">
                <div class="card-header">
                    <h3><i class="fas fa-boxes"></i> Listado de Productos</h3>
                    <a href="create.php" class="btn-primary">
                        <i class="fas fa-plus"></i> Nuevo Producto
                    </a>
                </div>

                <!-- Search Bar -->
                <div class="search-bar">
                    <form method="GET" action="">
                        <input type="text" name="search" placeholder="Buscar por código o nombre..."
                            value="<?php echo htmlspecialchars($data['search']); ?>">
                        <button type="submit">
                            <i class="fas fa-search"></i> Buscar
                        </button>
                        <?php if ($data['search']): ?>
                            <a href="index.php" class="btn-secondary">Limpiar</a>
                        <?php endif; ?>
                    </form>
                </div>

                <!-- Products Grid -->
                <div class="products-grid">
                    <?php if (empty($data['products'])): ?>
                        <div class="empty-state">
                            <i class="fas fa-box-open"></i>
                            <p>No hay productos registrados</p>
                            <a href="create.php" class="btn-primary">Crear primer producto</a>
                        </div>
                    <?php else: ?>
                        <?php foreach ($data['products'] as $product): ?>
                            <div class="product-card">
                                <div class="product-image">
                                    <?php
                                    $imageUrl = '/practicas/ferreteria/assets/img/no-image.png';
                                    if (!empty($product['image_url'])) {
                                        if (strpos($product['image_url'], 'http') === 0 || strpos($product['image_url'], '/') === 0) {
                                            $imageUrl = $product['image_url'];
                                        } else {
                                            $imageUrl = '/practicas/ferreteria/uploads/products/' . $product['image_url'];
                                        }
                                    }
                                    ?>
                                    <img src="<?php echo $imageUrl; ?>"
                                        alt="<?php echo htmlspecialchars($product['name']); ?>"
                                        onerror="this.src='/practicas/ferreteria/assets/img/no-image.png'">
                                    <?php if ($product['stock'] <= $product['min_stock'] && $product['stock'] > 0): ?>
                                        <span class="stock-badge low-stock">Stock Bajo</span>
                                    <?php elseif ($product['stock'] == 0): ?>
                                        <span class="stock-badge out-stock">Agotado</span>
                                    <?php endif; ?>
                                </div>
                                <div class="product-info">
                                    <div class="product-code"><?php echo $product['code']; ?></div>
                                    <h4 class="product-name"><?php echo htmlspecialchars($product['name']); ?></h4>
                                    <div class="product-category">
                                        <i class="fas fa-tag"></i> <?php echo $product['category_name'] ?? 'Sin categoría'; ?>
                                    </div>
                                    <div class="product-price">RD$ <?php echo number_format($product['price'], 2); ?></div>
                                    <div class="product-stock">
                                        <i class="fas fa-box"></i> Stock:
                                        <span class="stock-value <?php echo $product['stock'] <= $product['min_stock'] ? 'warning' : ''; ?>">
                                            <?php echo $product['stock']; ?>
                                        </span>
                                    </div>
                                    <div class="product-status">
                                        <span class="badge <?php echo $product['is_active'] ? 'badge-success' : 'badge-danger'; ?>">
                                            <?php echo $product['is_active'] ? 'Activo' : 'Inactivo'; ?>
                                        </span>
                                    </div>
                                    <div class="product-actions">
                                        <a href="edit.php?id=<?php echo $product['id']; ?>" class="btn-icon btn-edit" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button onclick="updateStock(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>')"
                                            class="btn-icon btn-stock" title="Actualizar Stock">
                                            <i class="fas fa-boxes"></i>
                                        </button>
                                        <button onclick="deleteProduct(<?php echo $product['id']; ?>, '<?php echo addslashes($product['name']); ?>')"
                                            class="btn-icon btn-delete" title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <!-- Pagination -->
                <?php if ($data['totalPages'] > 1): ?>
                    <div class="pagination">
                        <?php for ($i = 1; $i <= $data['totalPages']; $i++): ?>
                            <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($data['search']); ?>"
                                class="<?php echo $i == $data['currentPage'] ? 'active' : ''; ?>">
                                <?php echo $i; ?>
                            </a>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<style>
    .card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .card-header h3 {
        font-size: 18px;
        color: #1e293b;
        margin: 0;
    }

    .btn-primary {
        background: #10b981;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s;
    }

    .btn-primary:hover {
        background: #059669;
        transform: translateY(-2px);
    }

    .btn-secondary {
        background: #64748b;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }

    .search-bar {
        margin-bottom: 25px;
    }

    .search-bar form {
        display: flex;
        gap: 10px;
    }

    .search-bar input {
        flex: 1;
        padding: 12px 15px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 14px;
        transition: all 0.2s;
    }

    .search-bar input:focus {
        outline: none;
        border-color: #3b82f6;
    }

    .search-bar button {
        padding: 12px 24px;
        background: #3b82f6;
        color: white;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 500;
    }

    .products-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
        gap: 25px;
        margin-top: 20px;
    }

    .product-card {
        background: white;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
        border: 1px solid #eef2f6;
    }

    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
    }

    .product-image {
        position: relative;
        height: 180px;
        background: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border-bottom: 1px solid #eef2f6;
    }

    .product-image img {
        width: auto;
        height: auto;
        max-width: 85%;
        max-height: 85%;
        object-fit: contain;
    }

    .stock-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 600;
        color: white;
    }

    .low-stock {
        background: #f59e0b;
    }

    .out-stock {
        background: #ef4444;
    }

    .product-info {
        padding: 15px;
    }

    .product-code {
        font-size: 11px;
        color: #64748b;
        margin-bottom: 5px;
    }

    .product-name {
        font-size: 15px;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .product-category {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 10px;
    }

    .product-category i {
        margin-right: 5px;
    }

    .product-price {
        font-size: 18px;
        font-weight: 700;
        color: #10b981;
        margin: 10px 0;
    }

    .product-stock {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 10px;
    }

    .stock-value.warning {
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

    .product-actions {
        display: flex;
        gap: 10px;
        margin-top: 15px;
        padding-top: 15px;
        border-top: 1px solid #eef2f6;
    }

    .btn-icon {
        flex: 1;
        padding: 8px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        transition: all 0.2s;
        cursor: pointer;
        border: none;
        font-size: 14px;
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

    .btn-delete {
        background: #ef4444;
        color: white;
    }

    .btn-delete:hover {
        background: #dc2626;
    }

    .pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 25px;
    }

    .pagination a {
        padding: 8px 14px;
        border: 1px solid #e2e8f0;
        text-decoration: none;
        color: #3b82f6;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .pagination a:hover {
        background: #3b82f6;
        color: white;
        border-color: #3b82f6;
    }

    .pagination a.active {
        background: #3b82f6;
        color: white;
        border-color: #3b82f6;
    }

    .empty-state {
        text-align: center;
        padding: 60px;
        color: #64748b;
    }

    .empty-state i {
        font-size: 64px;
        margin-bottom: 20px;
    }

    .data-card {
        background: white;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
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
                        reason: 'Ajuste manual'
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

    function deleteProduct(id, name) {
        if (confirm(`¿Está seguro de eliminar el producto "${name}"?`)) {
            fetch('../../../api/products_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        action: 'delete',
                        id: id
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Producto eliminado exitosamente');
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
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