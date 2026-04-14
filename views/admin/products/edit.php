<?php
require_once __DIR__ . '/../../../controllers/ProductController.php';

$productController = new ProductController();

if (!isset($_GET['id'])) {
    header('Location: index.php?error=ID no especificado');
    exit();
}

$data = $productController->edit($_GET['id']);

$page_title = 'Editar Producto';
$extra_css = 'form.css';

// Procesar formulario
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $productController->update($_GET['id'], $_POST);

    if ($result['success']) {
        $success = $result['message'];
        // Actualizar datos
        $data = $productController->edit($_GET['id']);
        header("refresh:2;url=index.php");
    } else {
        $error = implode('<br>', $result['errors']);
    }
}

include_once __DIR__ . '/../../../includes/header.php';
?>

<div class="admin-container">
    <?php include_once __DIR__ . '/../sidebar.php'; ?>

    <main class="main-content">
        <header class="content-header">
            <h1>Editar Producto</h1>
            <a href="index.php" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver
            </a>
        </header>

        <div class="content-body">
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $success; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="" class="product-form">
                <div class="form-grid">
                    <div class="form-section">
                        <h3>Información Básica</h3>

                        <div class="form-group">
                            <label for="code">Código del Producto *</label>
                            <input type="text" id="code" name="code" required
                                value="<?php echo htmlspecialchars($data['product']['code']); ?>">
                        </div>

                        <div class="form-group">
                            <label for="name">Nombre del Producto *</label>
                            <input type="text" id="name" name="name" required
                                value="<?php echo htmlspecialchars($data['product']['name']); ?>">
                        </div>

                        <div class="form-group">
                            <label for="description">Descripción</label>
                            <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($data['product']['description']); ?></textarea>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="category_id">Categoría</label>
                                <select id="category_id" name="category_id">
                                    <option value="">Seleccione una categoría</option>
                                    <?php
                                    require_once __DIR__ . '/../../../config/database.php';
                                    $db = new Database();
                                    $conn = $db->getConnection();
                                    $stmt = $conn->query("SELECT id, name FROM categories ORDER BY name");
                                    while ($cat = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                        $selected = ($data['product']['category_id'] == $cat['id']) ? 'selected' : '';
                                        echo "<option value='{$cat['id']}' $selected>{$cat['name']}</option>";
                                    }
                                    ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="provider_id">Proveedor</label>
                                <select id="provider_id" name="provider_id">
                                    <option value="">Seleccione un proveedor</option>
                                    <?php foreach ($data['providers'] as $provider): ?>
                                        <option value="<?php echo $provider['id']; ?>"
                                            <?php echo ($data['product']['provider_id'] == $provider['id']) ? 'selected' : ''; ?>>
                                            <?php echo htmlspecialchars($provider['company_name']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Información de Precios y Stock</h3>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="price">Precio (RD$) *</label>
                                <input type="number" id="price" name="price" step="0.01" required
                                    value="<?php echo $data['product']['price']; ?>">
                            </div>

                            <div class="form-group">
                                <label for="stock">Stock Actual</label>
                                <input type="number" id="stock" name="stock"
                                    value="<?php echo $data['product']['stock']; ?>">
                                <small>Este valor se puede actualizar en la gestión de inventario</small>
                            </div>

                            <div class="form-group">
                                <label for="min_stock">Stock Mínimo</label>
                                <input type="number" id="min_stock" name="min_stock"
                                    value="<?php echo $data['product']['min_stock']; ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="is_active" value="1"
                                    <?php echo $data['product']['is_active'] ? 'checked' : ''; ?>>
                                <span>Producto Activo</span>
                            </label>
                        </div>

                        <?php if ($data['product']['image_url']): ?>
                            <div class="form-group">
                                <label>Imagen Actual</label>
                                <div class="current-image">
                                    <img src="/practicas/ferreteria/uploads/products/<?php echo $data['product']['image_url']; ?>"
                                        alt="Imagen actual" style="max-width: 150px;">
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> Actualizar Producto
                    </button>
                    <a href="index.php" class="btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </main>
</div>

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>