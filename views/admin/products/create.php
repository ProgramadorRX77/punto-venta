<?php
require_once __DIR__ . '/../../../controllers/ProductController.php';

$productController = new ProductController();
$data = $productController->create();

$page_title = 'Nuevo Producto';

// Procesar formulario
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar que se envió el formulario correctamente
    if (isset($_POST['action']) && $_POST['action'] === 'create_product') {

        // Preparar datos del producto
        $productData = [
            'code' => $_POST['code'] ?? '',
            'name' => $_POST['name'] ?? '',
            'description' => $_POST['description'] ?? '',
            'price' => $_POST['price'] ?? 0,
            'stock' => $_POST['stock'] ?? 0,
            'min_stock' => $_POST['min_stock'] ?? 5,
            'provider_id' => $_POST['provider_id'] ?? null,
            'category_id' => $_POST['category_id'] ?? null,
            'is_active' => isset($_POST['is_active']) ? 1 : 0
        ];

        // Procesar imagen si se subió
        $imageFile = null;
        if (isset($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
            $imageFile = $_FILES['image'];
        }

        // Guardar producto
        $result = $productController->store($productData, $imageFile);

        if ($result['success']) {
            $success = $result['message'];
            // Redirigir después de 2 segundos
            header("refresh:2;url=index.php");
        } else {
            $error = implode('<br>', $result['errors']);
        }
    }
}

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
                <h1>Nuevo Producto</h1>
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
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h3><i class="fas fa-plus-circle"></i> Crear Nuevo Producto</h3>
                    <a href="index.php" class="btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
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

                <form method="POST" action="" class="product-form" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="create_product">

                    <div class="form-grid">
                        <div class="form-section">
                            <h3><i class="fas fa-info-circle"></i> Información Básica</h3>

                            <div class="form-group">
                                <label for="code">Código del Producto *</label>
                                <input type="text" id="code" name="code" required
                                    value="<?php echo htmlspecialchars($_POST['code'] ?? ''); ?>"
                                    placeholder="Ej: PROD-001">
                                <small>Debe ser único en el sistema</small>
                            </div>

                            <div class="form-group">
                                <label for="name">Nombre del Producto *</label>
                                <input type="text" id="name" name="name" required
                                    value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                                    placeholder="Ej: Martillo de Carpintero">
                            </div>

                            <div class="form-group">
                                <label for="description">Descripción</label>
                                <textarea id="description" name="description" rows="4"
                                    placeholder="Descripción detallada del producto"><?php echo htmlspecialchars($_POST['description'] ?? ''); ?></textarea>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="category_id">Categoría</label>
                                    <select id="category_id" name="category_id">
                                        <option value="">Seleccione una categoría</option>
                                        <?php
                                        // Obtener categorías
                                        require_once __DIR__ . '/../../../config/database.php';
                                        $db = new Database();
                                        $conn = $db->getConnection();
                                        $stmt = $conn->query("SELECT id, name FROM categories ORDER BY name");
                                        while ($cat = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                            $selected = (isset($_POST['category_id']) && $_POST['category_id'] == $cat['id']) ? 'selected' : '';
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
                                                <?php echo (isset($_POST['provider_id']) && $_POST['provider_id'] == $provider['id']) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($provider['company_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3><i class="fas fa-chart-line"></i> Información de Precios y Stock</h3>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="price">Precio (RD$) *</label>
                                    <input type="number" id="price" name="price" step="0.01" required
                                        value="<?php echo htmlspecialchars($_POST['price'] ?? ''); ?>"
                                        placeholder="0.00">
                                </div>

                                <div class="form-group">
                                    <label for="stock">Stock Inicial</label>
                                    <input type="number" id="stock" name="stock"
                                        value="<?php echo htmlspecialchars($_POST['stock'] ?? '0'); ?>">
                                </div>

                                <div class="form-group">
                                    <label for="min_stock">Stock Mínimo</label>
                                    <input type="number" id="min_stock" name="min_stock"
                                        value="<?php echo htmlspecialchars($_POST['min_stock'] ?? '5'); ?>">
                                    <small>Alerta cuando el stock baje de este número</small>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="image">Imagen del Producto</label>
                                <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
                                <small>Formatos permitidos: JPG, PNG, GIF, WEBP. Máximo 5MB</small>
                                <div id="image-preview" class="image-preview"></div>
                            </div>

                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="is_active" value="1" checked>
                                    <span>Producto Activo</span>
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary" id="submitBtn">
                            <i class="fas fa-save"></i> Guardar Producto
                        </button>
                        <a href="index.php" class="btn-secondary">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<style>
    .product-form {
        margin-top: 20px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
    }

    .form-section {
        background: #f8f9fa;
        padding: 25px;
        border-radius: 12px;
    }

    .form-section h3 {
        margin-bottom: 20px;
        color: #2c3e50;
        border-bottom: 2px solid #3498db;
        padding-bottom: 10px;
    }

    .form-section h3 i {
        color: #3498db;
        margin-right: 8px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #2c3e50;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 10px 12px;
        border: 2px solid #e9ecef;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #3498db;
        box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
    }

    .form-group small {
        display: block;
        margin-top: 5px;
        font-size: 12px;
        color: #7f8c8d;
    }

    .checkbox-label {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }

    .checkbox-label input {
        width: auto;
    }

    .image-preview {
        margin-top: 10px;
        max-width: 150px;
    }

    .image-preview img {
        width: 100%;
        border-radius: 8px;
        border: 1px solid #ddd;
        padding: 5px;
    }

    .form-actions {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #e9ecef;
        display: flex;
        gap: 15px;
        justify-content: flex-end;
    }

    .alert {
        padding: 15px 20px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .alert-success {
        background: #d4edda;
        color: #155724;
        border-left: 4px solid #27ae60;
    }

    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        border-left: 4px solid #e74c3c;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    // Previsualizar imagen antes de subir
    document.getElementById('image').addEventListener('change', function(e) {
        const preview = document.getElementById('image-preview');
        preview.innerHTML = '';

        if (this.files && this.files[0]) {
            const file = this.files[0];

            // Validar tipo de archivo
            const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            if (!allowedTypes.includes(file.type)) {
                alert('Tipo de archivo no permitido. Solo JPG, PNG, GIF, WEBP');
                this.value = '';
                return;
            }

            // Validar tamaño (5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('El archivo es demasiado grande. Máximo 5MB');
                this.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                preview.appendChild(img);
            }
            reader.readAsDataURL(file);
        }
    });

    // Validar formulario antes de enviar
    document.querySelector('.product-form').addEventListener('submit', function(e) {
        const code = document.getElementById('code').value;
        const name = document.getElementById('name').value;
        const price = document.getElementById('price').value;

        if (!code.trim()) {
            alert('El código del producto es requerido');
            e.preventDefault();
            return false;
        }

        if (!name.trim()) {
            alert('El nombre del producto es requerido');
            e.preventDefault();
            return false;
        }

        if (!price || price <= 0) {
            alert('El precio debe ser mayor a 0');
            e.preventDefault();
            return false;
        }

        // Deshabilitar botón para evitar doble envío
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';

        return true;
    });

    // Toggle sidebar en móvil
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');

    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    }
</script>

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>