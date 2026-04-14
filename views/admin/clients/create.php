<?php
require_once __DIR__ . '/../../../controllers/ClientController.php';

$clientController = new ClientController();

$page_title = 'Nuevo Cliente';

// Procesar formulario
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $clientController->store($_POST);

    if ($result['success']) {
        $success = $result['message'];
        header("refresh:2;url=index.php");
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
                <h1>Nuevo Cliente</h1>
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
                    <h3><i class="fas fa-user-plus"></i> Datos del Cliente</h3>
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

                <form method="POST" action="" class="client-form">
                    <div class="form-grid">
                        <div class="form-section">
                            <h3><i class="fas fa-building"></i> Información Personal</h3>

                            <div class="form-group">
                                <label for="name">Nombre Completo *</label>
                                <input type="text" id="name" name="name" required
                                    value="<?php echo htmlspecialchars($_POST['name'] ?? ''); ?>"
                                    placeholder="Ej: Juan Pérez Martínez">
                            </div>

                            <div class="form-group">
                                <label for="rnc">RNC (opcional)</label>
                                <input type="text" id="rnc" name="rnc" maxlength="11" pattern="[0-9]{11}"
                                    value="<?php echo htmlspecialchars($_POST['rnc'] ?? ''); ?>"
                                    placeholder="11 dígitos numéricos">
                                <small>Ingrese solo números, 11 dígitos</small>
                            </div>

                            <div class="form-group">
                                <label for="address">Dirección</label>
                                <textarea id="address" name="address" rows="3"
                                    placeholder="Dirección completa del cliente"><?php echo htmlspecialchars($_POST['address'] ?? ''); ?></textarea>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3><i class="fas fa-phone-alt"></i> Información de Contacto</h3>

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
                                    placeholder="Ej: cliente@example.com">
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i> Guardar Cliente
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
    .client-form {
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
        padding: 10px 12px;
        border: 2px solid #e9ecef;
        border-radius: 8px;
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
    }
</style>

<script>
    // Validar RNC (11 dígitos numéricos)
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