<?php
require_once __DIR__ . '/../../../controllers/ProviderController.php';

$providerController = new ProviderController();

$page_title = 'Nuevo Proveedor';
$extra_css = 'form.css';

// Procesar formulario
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $providerController->store($_POST);

    if ($result['success']) {
        $success = $result['message'];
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
            <h1>Nuevo Proveedor</h1>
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

            <form method="POST" action="" class="provider-form">
                <div class="form-grid">
                    <div class="form-section">
                        <h3>Información de la Empresa</h3>

                        <div class="form-group">
                            <label for="rnc">RNC *</label>
                            <input type="text" id="rnc" name="rnc" required
                                value="<?php echo htmlspecialchars($_POST['rnc'] ?? ''); ?>"
                                maxlength="11" pattern="[0-9]{11}"
                                placeholder="Ej: 12345678901">
                            <small>11 dígitos, solo números</small>
                        </div>

                        <div class="form-group">
                            <label for="company_name">Nombre de la Empresa *</label>
                            <input type="text" id="company_name" name="company_name" required
                                value="<?php echo htmlspecialchars($_POST['company_name'] ?? ''); ?>"
                                placeholder="Ej: Ferretería Central SRL">
                        </div>

                        <div class="form-group">
                            <label for="address">Dirección</label>
                            <textarea id="address" name="address" rows="3"
                                placeholder="Dirección completa de la empresa"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                        </div>
                    </div>

                    <div class="form-section">
                        <h3>Información de Contacto</h3>

                        <div class="form-group">
                            <label for="contact_name">Nombre del Contacto</label>
                            <input type="text" id="contact_name" name="contact_name"
                                value="<?php echo htmlspecialchars($_POST['contact_name'] ?? ''); ?>"
                                placeholder="Ej: Juan Pérez">
                        </div>

                        <div class="form-group">
                            <label for="phone">Teléfono</label>
                            <input type="tel" id="phone" name="phone"
                                value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                                placeholder="Ej: 809-555-1234">
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email"
                                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                placeholder="Ej: ventas@ferreteria.com">
                        </div>

                        <div class="form-group">
                            <label class="checkbox-label">
                                <input type="checkbox" name="is_active" value="1" checked>
                                <span>Proveedor Activo</span>
                            </label>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-save"></i> Guardar Proveedor
                    </button>
                    <a href="index.php" class="btn-secondary">
                        <i class="fas fa-times"></i> Cancelar
                    </a>
                </div>
            </form>
        </div>
    </main>
</div>

<style>
    .provider-form {
        background: white;
        border-radius: 10px;
        padding: 30px;
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
    }

    .form-section {
        background: #f8f9fa;
        padding: 20px;
        border-radius: 8px;
    }

    .form-section h3 {
        margin-bottom: 20px;
        color: #2c3e50;
        border-bottom: 2px solid #3498db;
        padding-bottom: 10px;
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
    .form-group textarea {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
        transition: all 0.3s;
    }

    .form-group input:focus,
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

    .form-actions {
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #ddd;
        display: flex;
        gap: 15px;
        justify-content: flex-end;
    }

    .btn-primary,
    .btn-secondary {
        padding: 12px 24px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        transition: all 0.3s;
    }

    .btn-primary {
        background: #27ae60;
        color: white;
    }

    .btn-primary:hover {
        background: #229954;
    }

    .btn-secondary {
        background: #95a5a6;
        color: white;
    }

    .btn-secondary:hover {
        background: #7f8c8d;
    }

    .alert {
        padding: 15px 20px;
        border-radius: 5px;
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

    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border-left: 4px solid #e74c3c;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>