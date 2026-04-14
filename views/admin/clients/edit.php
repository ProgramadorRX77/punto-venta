<?php
require_once __DIR__ . '/../../../controllers/ClientController.php';

$clientController = new ClientController();

if (!isset($_GET['id'])) {
    header('Location: index.php?error=ID no especificado');
    exit();
}

$data = $clientController->edit($_GET['id']);
$client = $data['client'];

$page_title = 'Editar Cliente';

// Procesar formulario
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $clientController->update($_GET['id'], $_POST);

    if ($result['success']) {
        $success = $result['message'];
        $data = $clientController->edit($_GET['id']);
        $client = $data['client'];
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
                <h1>Editar Cliente</h1>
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
                    <h3><i class="fas fa-user-edit"></i> Editar Cliente</h3>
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
                                    value="<?php echo htmlspecialchars($client['name']); ?>">
                            </div>

                            <div class="form-group">
                                <label for="rnc">RNC</label>
                                <input type="text" id="rnc" name="rnc" maxlength="11" pattern="[0-9]{11}"
                                    value="<?php echo htmlspecialchars($client['rnc']); ?>">
                                <small>Ingrese solo números, 11 dígitos</small>
                            </div>

                            <div class="form-group">
                                <label for="address">Dirección</label>
                                <textarea id="address" name="address" rows="3"><?php echo htmlspecialchars($client['address']); ?></textarea>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3><i class="fas fa-phone-alt"></i> Información de Contacto</h3>

                            <div class="form-group">
                                <label for="phone">Teléfono</label>
                                <input type="tel" id="phone" name="phone"
                                    value="<?php echo htmlspecialchars($client['phone']); ?>">
                            </div>

                            <div class="form-group">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email"
                                    value="<?php echo htmlspecialchars($client['email']); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-save"></i> Actualizar Cliente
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

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>