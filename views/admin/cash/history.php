<?php
require_once __DIR__ . '/../../../controllers/CashController.php';

// Verificar si es una solicitud de exportación
if (isset($_GET['export'])) {
    $cashController = new CashController();
    $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : null;
    $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : null;

    if ($_GET['export'] == 'html') {
        $cashController->exportHistoryHTML($startDate, $endDate);
    } else {
        $cashController->exportHistory($startDate, $endDate);
    }
    exit();
}

$cashController = new CashController();
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$startDate = isset($_GET['start_date']) ? $_GET['start_date'] : null;
$endDate = isset($_GET['end_date']) ? $_GET['end_date'] : null;

$historyData = $cashController->getHistory($page, 20, $startDate, $endDate);

$page_title = 'Historial de Caja';

include_once __DIR__ . '/../../../includes/header.php';
?>

<!-- Resto del HTML igual... -->

<div class="admin-wrapper">
    <?php include_once __DIR__ . '/../sidebar.php'; ?>

    <main class="main-content">
        <div class="top-bar">
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="page-title">
                <h1>Historial de Caja</h1>
            </div>
            <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?>
                </div>
            </div>
        </div>

        <!-- Dos opciones de exportación -->
        <div style="display: flex; gap: 10px;">
            <a href="?export=csv<?php echo $startDate ? '&start_date=' . $startDate : ''; ?><?php echo $endDate ? '&end_date=' . $endDate : ''; ?>"
                class="btn-success">
                <i class="fas fa-file-excel"></i> Exportar a Excel (CSV)
            </a>
            <a href="?export=html<?php echo $startDate ? '&start_date=' . $startDate : ''; ?><?php echo $endDate ? '&end_date=' . $endDate : ''; ?>"
                class="btn-success" style="background: #f59e0b;">
                <i class="fas fa-file-excel"></i> Exportar a Excel (Formato)
            </a>
            <a href="index.php" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Volver a Caja
            </a>
        </div>

        <!-- Filtros de fecha -->
        <div class="filter-section">
            <form method="GET" action="" class="filter-form">
                <div class="filter-row">
                    <div class="filter-group">
                        <label><i class="fas fa-calendar-alt"></i> Fecha Inicio:</label>
                        <input type="date" name="start_date" value="<?php echo $startDate; ?>" class="form-control">
                    </div>
                    <div class="filter-group">
                        <label><i class="fas fa-calendar-alt"></i> Fecha Fin:</label>
                        <input type="date" name="end_date" value="<?php echo $endDate; ?>" class="form-control">
                    </div>
                    <div class="filter-group">
                        <label>&nbsp;</label>
                        <button type="submit" class="btn-primary">
                            <i class="fas fa-search"></i> Filtrar
                        </button>
                    </div>
                    <?php if ($startDate || $endDate): ?>
                        <div class="filter-group">
                            <label>&nbsp;</label>
                            <a href="history.php" class="btn-clear-filter">
                                <i class="fas fa-times"></i> Limpiar filtros
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <div class="table-responsive">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Fecha Apertura</th>
                        <th>Usuario</th>
                        <th>Monto Inicial</th>
                        <th>Ventas Efectivo</th>
                        <th>Ventas Tarjeta</th>
                        <th>Transferencias</th>
                        <th>Gastos</th>
                        <th>Efectivo Esperado</th>
                        <th>Monto Cierre</th>
                        <th>Diferencia</th>
                        <th>Fecha Cierre</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($historyData['history'])): ?>
                        <tr>
                            <td colspan="13" class="text-center">No hay registros de caja en el período seleccionado
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($historyData['history'] as $record): ?>
                            <tr>
                                <td><?php echo $record['id']; ?></td>
                                <td><?php echo date('d/m/Y H:i', strtotime($record['opening_date'])); ?></td>
                                <td><?php echo htmlspecialchars($record['user_name']); ?></td>
                                <td>RD$ <?php echo number_format($record['opening_amount'], 2); ?></td>
                                <td>RD$ <?php echo number_format($record['cash_sales'], 2); ?></td>
                                <td>RD$ <?php echo number_format($record['card_sales'], 2); ?></td>
                                <td>RD$ <?php echo number_format($record['transfer_sales'], 2); ?></td>
                                <td>RD$ <?php echo number_format($record['expenses'], 2); ?></td>
                                <td><strong>RD$ <?php echo number_format($record['expected_amount'], 2); ?></strong>
                                </td>
                                <td>RD$ <?php echo number_format($record['closing_amount'], 2); ?></td>
                                <td
                                    class="<?php echo ($record['closing_amount'] - $record['expected_amount']) >= 0 ? 'positive' : 'negative'; ?>">
                                    RD$
                                    <?php echo number_format($record['closing_amount'] - $record['expected_amount'], 2); ?>
                                </td>
                                <td><?php echo $record['closing_date'] ? date('d/m/Y H:i', strtotime($record['closing_date'])) : '-'; ?>
                                </td>
                                <td>
                                    <span
                                        class="badge <?php echo $record['status'] == 'closed' ? 'badge-success' : 'badge-warning'; ?>">
                                        <?php echo $record['status'] == 'closed' ? 'Cerrada' : 'Abierta'; ?>
                                    </span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Paginación -->
        <?php if ($historyData['pages'] > 1): ?>
            <div class="pagination">
                <?php for ($i = 1; $i <= $historyData['pages']; $i++): ?>
                    <a href="?page=<?php echo $i; ?><?php echo $startDate ? '&start_date=' . $startDate : ''; ?><?php echo $endDate ? '&end_date=' . $endDate : ''; ?>"
                        class="<?php echo $i == $historyData['current_page'] ? 'active' : ''; ?>">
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
    .filter-section {
        background: #f8fafc;
        padding: 20px;
        border-radius: 12px;
        margin-bottom: 25px;
    }

    .filter-form {
        margin-top: 0;
    }

    .filter-row {
        display: flex;
        gap: 15px;
        align-items: flex-end;
        flex-wrap: wrap;
    }

    .filter-group {
        flex: 1;
        min-width: 180px;
    }

    .filter-group label {
        display: block;
        margin-bottom: 5px;
        font-size: 12px;
        color: #64748b;
        font-weight: 500;
    }

    .filter-group label i {
        margin-right: 5px;
    }

    .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.2s;
    }

    .form-control:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
    }

    .btn-primary {
        background: #3b82f6;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        transition: all 0.2s;
    }

    .btn-primary:hover {
        background: #2563eb;
        transform: translateY(-2px);
    }

    .btn-clear-filter {
        background: #64748b;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 14px;
        transition: all 0.2s;
    }

    .btn-clear-filter:hover {
        background: #475569;
        transform: translateY(-2px);
    }

    .btn-success {
        background: #10b981;
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        transition: all 0.2s;
    }

    .btn-success:hover {
        background: #059669;
        transform: translateY(-2px);
    }

    .btn-secondary {
        background: #64748b;
        color: white;
        padding: 8px 16px;
        border-radius: 8px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
    }

    .data-card {
        background: white;
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .table-responsive {
        overflow-x: auto;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .data-table th,
    .data-table td {
        padding: 12px 8px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .data-table th {
        background: #f8fafc;
        font-weight: 600;
        color: #1e293b;
        white-space: nowrap;
    }

    .positive {
        color: #10b981;
        font-weight: bold;
    }

    .negative {
        color: #ef4444;
        font-weight: bold;
    }

    .badge {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 500;
        display: inline-block;
    }

    .badge-success {
        background: #d1fae5;
        color: #065f46;
    }

    .badge-warning {
        background: #fed7aa;
        color: #9a3412;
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

    .text-center {
        text-align: center;
    }
</style>

<script>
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