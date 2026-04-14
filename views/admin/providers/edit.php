<?php
require_once __DIR__ . '/../../../controllers/ProviderController.php';

$providerController = new ProviderController();

if (!isset($_GET['id'])) {
    header('Location: index.php?error=ID no especificado');
    exit();
}

$data = $providerController->edit($_GET['id']);
$provider = $data['provider'];

$page_title = 'Editar Proveedor';

// Procesar formulario
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $providerController->update($_GET['id'], $_POST);

    if ($result['success']) {
        $success = $result['message'];
        $data = $providerController->edit($_GET['id']);
        $provider = $data['provider'];
        echo '<script>setTimeout(function(){ window.location.href = "index.php"; }, 2000);</script>';
    } else {
        $error = implode('<br>', $result['errors']);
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
                <h1>Editar Proveedor</h1>
            </div>
            <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?>
                </div>
            </div>
        </div>

        <div class="content-area">
            <div class="form-container">
                <div class="form-header">
                    <div class="form-header-left">
                        <i class="fas fa-truck"></i>
                        <h2>Editar Proveedor</h2>
                        <p>Actualice la información del proveedor en el sistema</p>
                    </div>
                    <a href="index.php" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Volver al listado
                    </a>
                </div>

                <?php if ($error): ?>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i>
                        <div class="alert-content">
                            <strong>Error:</strong> <?php echo $error; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <div class="alert-content">
                            <strong>¡Éxito!</strong> <?php echo $success; ?>
                        </div>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" class="provider-form">
                    <div class="form-grid">
                        <!-- Columna izquierda - Información de la empresa -->
                        <div class="form-section">
                            <div class="section-title">
                                <i class="fas fa-building"></i>
                                <h3>Información de la Empresa</h3>
                            </div>

                            <div class="form-group">
                                <label for="rnc">
                                    <i class="fas fa-id-card"></i>
                                    RNC <span class="required">*</span>
                                </label>
                                <input type="text"
                                    id="rnc"
                                    name="rnc"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($provider['rnc']); ?>"
                                    maxlength="11"
                                    pattern="[0-9]{11}"
                                    placeholder="Ej: 12345678901"
                                    required>
                                <small class="form-hint">Ingrese los 11 dígitos del RNC</small>
                            </div>

                            <div class="form-group">
                                <label for="company_name">
                                    <i class="fas fa-store"></i>
                                    Nombre de la Empresa <span class="required">*</span>
                                </label>
                                <input type="text"
                                    id="company_name"
                                    name="company_name"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($provider['company_name']); ?>"
                                    placeholder="Ej: Ferretería Central SRL"
                                    required>
                            </div>

                            <div class="form-group">
                                <label for="address">
                                    <i class="fas fa-map-marker-alt"></i>
                                    Dirección
                                </label>
                                <textarea id="address"
                                    name="address"
                                    class="form-control"
                                    rows="4"
                                    placeholder="Dirección completa de la empresa"><?php echo htmlspecialchars($provider['address']); ?></textarea>
                            </div>
                        </div>

                        <!-- Columna derecha - Información de contacto -->
                        <div class="form-section">
                            <div class="section-title">
                                <i class="fas fa-address-card"></i>
                                <h3>Información de Contacto</h3>
                            </div>

                            <div class="form-group">
                                <label for="contact_name">
                                    <i class="fas fa-user-tie"></i>
                                    Persona de Contacto
                                </label>
                                <input type="text"
                                    id="contact_name"
                                    name="contact_name"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($provider['contact_name']); ?>"
                                    placeholder="Ej: Juan Pérez">
                                <small class="form-hint">Persona principal de contacto</small>
                            </div>

                            <div class="form-group">
                                <label for="phone">
                                    <i class="fas fa-phone-alt"></i>
                                    Teléfono
                                </label>
                                <input type="tel"
                                    id="phone"
                                    name="phone"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($provider['phone']); ?>"
                                    placeholder="Ej: 809-555-1234">
                            </div>

                            <div class="form-group">
                                <label for="email">
                                    <i class="fas fa-envelope"></i>
                                    Correo Electrónico
                                </label>
                                <input type="email"
                                    id="email"
                                    name="email"
                                    class="form-control"
                                    value="<?php echo htmlspecialchars($provider['email']); ?>"
                                    placeholder="Ej: ventas@ferreteria.com">
                            </div>

                            <div class="form-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="is_active" value="1"
                                        <?php echo $provider['is_active'] ? 'checked' : ''; ?>>
                                    <span>
                                        <i class="fas fa-toggle-on"></i>
                                        Proveedor Activo
                                    </span>
                                </label>
                                <small class="form-hint">Los proveedores inactivos no aparecerán en los listados</small>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-save">
                            <i class="fas fa-save"></i> Actualizar Proveedor
                        </button>
                        <a href="index.php" class="btn-cancel">
                            <i class="fas fa-times"></i> Cancelar
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>

<style>
    /* Contenedor principal del formulario */
    .form-container {
        background: white;
        border-radius: 16px;
        padding: 30px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    /* Cabecera del formulario */
    .form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
        padding-bottom: 20px;
        border-bottom: 2px solid #eef2f6;
    }

    .form-header-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .form-header-left i {
        font-size: 40px;
        color: #3b82f6;
        background: #eff6ff;
        padding: 15px;
        border-radius: 16px;
    }

    .form-header-left h2 {
        font-size: 24px;
        color: #1e293b;
        margin: 0 0 5px 0;
    }

    .form-header-left p {
        color: #64748b;
        margin: 0;
        font-size: 14px;
    }

    .btn-back {
        background: #f1f5f9;
        color: #1e293b;
        padding: 10px 20px;
        border-radius: 10px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
        font-size: 14px;
        font-weight: 500;
    }

    .btn-back:hover {
        background: #e2e8f0;
    }

    /* Grid de 2 columnas */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 30px;
        margin-bottom: 30px;
    }

    /* Secciones del formulario */
    .form-section {
        background: #f8fafc;
        border-radius: 16px;
        padding: 25px;
        border: 1px solid #eef2f6;
    }

    .section-title {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 25px;
        padding-bottom: 15px;
        border-bottom: 2px solid #e2e8f0;
    }

    .section-title i {
        font-size: 20px;
        color: #3b82f6;
    }

    .section-title h3 {
        font-size: 18px;
        color: #1e293b;
        margin: 0;
        font-weight: 600;
    }

    /* Grupos de formulario */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #1e293b;
        font-size: 14px;
    }

    .form-group label i {
        margin-right: 8px;
        color: #64748b;
        width: 18px;
    }

    .required {
        color: #ef4444;
        margin-left: 3px;
    }

    .form-control {
        width: 100%;
        padding: 12px 15px;
        border: 2px solid #e2e8f0;
        border-radius: 10px;
        font-size: 14px;
        font-family: inherit;
        transition: all 0.2s;
        background: white;
    }

    .form-control:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 100px;
    }

    .form-hint {
        display: block;
        margin-top: 5px;
        font-size: 12px;
        color: #64748b;
    }

    /* Checkbox personalizado */
    .checkbox-label {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
        padding: 10px 0;
    }

    .checkbox-label input {
        width: 18px;
        height: 18px;
        cursor: pointer;
    }

    .checkbox-label span {
        font-weight: 500;
        color: #1e293b;
    }

    .checkbox-label span i {
        margin-right: 5px;
    }

    /* Alertas */
    .alert {
        display: flex;
        align-items: flex-start;
        gap: 12px;
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 20px;
    }

    .alert i {
        font-size: 20px;
        margin-top: 2px;
    }

    .alert-content {
        flex: 1;
    }

    .alert-content strong {
        display: block;
        margin-bottom: 5px;
    }

    .alert-danger {
        background: #fef2f2;
        border-left: 4px solid #ef4444;
        color: #991b1b;
    }

    .alert-success {
        background: #f0fdf4;
        border-left: 4px solid #22c55e;
        color: #166534;
    }

    /* Botones de acción */
    .form-actions {
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        padding-top: 20px;
        border-top: 1px solid #eef2f6;
    }

    .btn-save {
        background: #10b981;
        color: white;
        padding: 12px 28px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.2s;
    }

    .btn-save:hover {
        background: #059669;
        transform: translateY(-2px);
    }

    .btn-cancel {
        background: #f1f5f9;
        color: #1e293b;
        padding: 12px 28px;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: all 0.2s;
    }

    .btn-cancel:hover {
        background: #e2e8f0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .form-container {
            padding: 20px;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 20px;
        }

        .form-header {
            flex-direction: column;
            gap: 15px;
            align-items: flex-start;
        }

        .form-actions {
            flex-direction: column;
        }

        .btn-save,
        .btn-cancel {
            justify-content: center;
        }
    }
</style>

<script>
    // Validar RNC (solo números, 11 dígitos)
    document.getElementById('rnc').addEventListener('input', function(e) {
        this.value = this.value.replace(/[^0-9]/g, '').slice(0, 11);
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