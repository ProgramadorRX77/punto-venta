<?php
require_once __DIR__ . '/../../../controllers/ClientController.php';

$clientController = new ClientController();

if (!isset($_GET['id'])) {
    header('Location: index.php?error=ID no especificado');
    exit();
}

$data = $clientController->view($_GET['id']);
$client = $data['client'];
$purchases = $data['purchases'];
$summary = $data['summary'];

$page_title = 'Detalle del Cliente';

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
                <h1>Detalle del Cliente</h1>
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
                        <i class="fas fa-shopping-cart"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $summary['total_purchases']; ?></h3>
                        <p>Compras Realizadas</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-info">
                        <h3>RD$ <?php echo number_format($summary['total_spent'], 2); ?></h3>
                        <p>Total Gastado</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div class="stat-info">
                        <h3>RD$ <?php echo number_format($summary['average_ticket'], 2); ?></h3>
                        <p>Ticket Promedio</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $summary['last_purchase'] ? date('d/m/Y', strtotime($summary['last_purchase'])) : 'Nunca'; ?></h3>
                        <p>Última Compra</p>
                    </div>
                </div>
            </div>

            <!-- Información del cliente -->
            <div class="data-card">
                <h3><i class="fas fa-user-circle"></i> Información del Cliente</h3>
                <div class="client-info-grid">
                    <div class="info-item">
                        <label>Nombre:</label>
                        <span><strong><?php echo htmlspecialchars($client['name']); ?></strong></span>
                    </div>
                    <div class="info-item">
                        <label>RNC:</label>
                        <span><?php echo $client['rnc'] ?? 'N/A'; ?></span>
                    </div>
                    <div class="info-item">
                        <label>Teléfono:</label>
                        <span><?php echo $client['phone'] ?? 'N/A'; ?></span>
                    </div>
                    <div class="info-item">
                        <label>Email:</label>
                        <span><?php echo $client['email'] ?? 'N/A'; ?></span>
                    </div>
                    <div class="info-item full-width">
                        <label>Dirección:</label>
                        <span><?php echo $client['address'] ?? 'N/A'; ?></span>
                    </div>
                </div>
                <div class="form-actions">
                    <a href="edit.php?id=<?php echo $client['id']; ?>" class="btn-primary">
                        <i class="fas fa-edit"></i> Editar Cliente
                    </a>
                    <a href="index.php" class="btn-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                </div>
            </div>

            <!-- Historial de compras -->
            <div class="data-card">
                <h3><i class="fas fa-history"></i> Historial de Compras</h3>
                <?php if (empty($purchases)): ?>
                    <div class="empty-state">
                        <i class="fas fa-shopping-bag"></i>
                        <p>Este cliente aún no ha realizado compras</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Factura</th>
                                    <th>Fecha</th>
                                    <th>Vendedor</th>
                                    <th>Subtotal</th>
                                    <th>ITBIS</th>
                                    <th>Total</th>
                                    <th>Método Pago</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($purchases as $sale): ?>
                                    <tr>
                                        <td><?php echo $sale['invoice_number']; ?></td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($sale['created_at'])); ?></td>
                                        <td><?php echo htmlspecialchars($sale['seller_name']); ?></td>
                                        <td>RD$ <?php echo number_format($sale['subtotal'], 2); ?></td>
                                        <td>RD$ <?php echo number_format($sale['tax'], 2); ?></td>
                                        <td class="total-amount">RD$ <?php echo number_format($sale['total'], 2); ?></td>
                                        <td>
                                            <?php
                                            $method = '';
                                            switch ($sale['payment_method']) {
                                                case 'cash':
                                                    $method = 'Efectivo';
                                                    break;
                                                case 'card':
                                                    $method = 'Tarjeta';
                                                    break;
                                                case 'transfer':
                                                    $method = 'Transferencia';
                                                    break;
                                                default:
                                                    $method = $sale['payment_method'];
                                            }
                                            echo $method;
                                            ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<style>
    .client-info-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin-bottom: 20px;
    }

    .info-item {
        padding: 10px;
        background: #f8f9fa;
        border-radius: 8px;
    }

    .info-item.full-width {
        grid-column: span 2;
    }

    .info-item label {
        display: block;
        font-size: 12px;
        color: #7f8c8d;
        margin-bottom: 5px;
    }

    .info-item span {
        font-size: 14px;
    }

    .total-amount {
        font-weight: bold;
        color: #27ae60;
    }

    .empty-state {
        text-align: center;
        padding: 40px;
        color: #7f8c8d;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 15px;
    }

    .form-actions {
        margin-top: 20px;
        display: flex;
        gap: 15px;
    }
</style>

<script>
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