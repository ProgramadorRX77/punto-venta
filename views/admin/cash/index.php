<?php
require_once __DIR__ . '/../../../controllers/CashController.php';

$cashController = new CashController();
$status = $cashController->getCashierStatus();

$page_title = 'Gestión de Caja';
$extra_js = 'admin/cash.js';

include_once __DIR__ . '/../../../includes/header.php';
?>

<div class="admin-container">
    <?php include_once __DIR__ . '/../sidebar.php'; ?>

    <main class="main-content">
        <header class="content-header">
            <h1>Gestión de Caja</h1>
            <div class="header-actions">
                <a href="history.php" class="btn-secondary">
                    <i class="fas fa-history"></i> Historial
                </a>
            </div>
            <br>
        </header>

        <div class="content-body">
            <?php if (!$status['is_open']): ?>
                <!-- Caja Cerrada -->
                <div class="cash-status closed">
                    <div class="status-icon">
                        <i class="fas fa-lock"></i>
                    </div>
                    <div class="status-info">
                        <h2>Caja Cerrada</h2>
                        <p>No hay una caja abierta para el día de hoy</p>
                    </div>
                    <button onclick="openCashier()" class="btn-primary btn-large">
                        <i class="fas fa-unlock-alt"></i> Abrir Caja
                    </button>
                </div>

                <!-- Modal para abrir caja -->
                <div id="openCashierModal" class="modal" style="display: none;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h3>Abrir Caja</h3>
                            <span class="close">&times;</span>
                        </div>
                        <div class="modal-body">
                            <form id="openCashierForm">
                                <div class="form-group">
                                    <label>Monto Inicial (RD$):</label>
                                    <input type="number" id="openingAmount" step="0.01" required>
                                    <small>Dinero en efectivo con el que se inicia la caja</small>
                                </div>
                                <div class="form-group">
                                    <label>Notas (opcional):</label>
                                    <textarea id="openingNotes" rows="3" placeholder="Observaciones al abrir la caja"></textarea>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn-cancel">Cancelar</button>
                            <button type="button" class="btn-save" onclick="confirmOpenCashier()">Abrir Caja</button>
                        </div>
                    </div>
                </div>

            <?php else: ?>
                <!-- Caja Abierta -->
                <div class="cash-status open">
                    <div class="status-icon">
                        <i class="fas fa-unlock-alt"></i>
                    </div>
                    <div class="status-info">
                        <h2>Caja Abierta</h2>
                        <p>Abierta por: <?php echo $status['cashier']['user_name']; ?></p>
                        <p>Fecha: <?php echo date('d/m/Y H:i', strtotime($status['cashier']['opening_date'])); ?></p>
                    </div>
                </div>

                <!-- Tarjetas de resumen -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon primary">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <div class="stat-info">
                            <h3>RD$ <?php echo number_format($status['cashier']['opening_amount'], 2); ?></h3>
                            <p>Monto Inicial</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <div class="stat-info">
                            <h3>RD$ <?php echo number_format($status['cashier']['cash_sales'], 2); ?></h3>
                            <p>Ventas en Efectivo</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon info">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div class="stat-info">
                            <h3>RD$ <?php echo number_format($status['cashier']['card_sales'], 2); ?></h3>
                            <p>Ventas con Tarjeta</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon warning">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <div class="stat-info">
                            <h3>RD$ <?php echo number_format($status['cashier']['transfer_sales'], 2); ?></h3>
                            <p>Transferencias</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon danger">
                            <i class="fas fa-receipt"></i>
                        </div>
                        <div class="stat-info">
                            <h3>RD$ <?php echo number_format($status['cashier']['expenses'], 2); ?></h3>
                            <p>Gastos</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon success">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <div class="stat-info">
                            <h3>RD$ <?php echo number_format($status['expected'], 2); ?></h3>
                            <p>Efectivo Esperado</p>
                            <small><?php echo $status['cashier']['opening_amount']; ?> + <?php echo $status['cashier']['cash_sales']; ?> - <?php echo $status['cashier']['expenses']; ?></small>
                        </div>
                    </div>
                </div>

                <!-- Acciones de caja -->
                <div class="actions-grid">
                    <div class="action-card" onclick="showExpenseModal()">
                        <i class="fas fa-receipt"></i>
                        <h3>Registrar Gasto</h3>
                        <p>Gastos menores, compras, etc.</p>
                    </div>
                    <div class="action-card" onclick="showCloseModal()">
                        <i class="fas fa-lock"></i>
                        <h3>Cerrar Caja</h3>
                        <p>Finalizar jornada y hacer arqueo</p>
                    </div>
                </div>

                <!-- Ventas del día -->
                <div class="data-card">
                    <h3>Resumen de Ventas del Día</h3>
                    <div class="summary-grid">
                        <div class="summary-item">
                            <span>Total Ventas:</span>
                            <strong><?php echo $status['daily_summary']['total_sales']; ?></strong>
                        </div>
                        <div class="summary-item">
                            <span>Monto Total:</span>
                            <strong>RD$ <?php echo number_format($status['daily_summary']['total_amount'], 2); ?></strong>
                        </div>
                        <div class="summary-item">
                            <span>Efectivo:</span>
                            <strong>RD$ <?php echo number_format($status['daily_summary']['cash_sales'], 2); ?></strong>
                        </div>
                        <div class="summary-item">
                            <span>Tarjeta:</span>
                            <strong>RD$ <?php echo number_format($status['daily_summary']['card_sales'], 2); ?></strong>
                        </div>
                        <div class="summary-item">
                            <span>Transferencia:</span>
                            <strong>RD$ <?php echo number_format($status['daily_summary']['transfer_sales'], 2); ?></strong>
                        </div>
                    </div>
                </div>

                <!-- Modal para gasto -->
                <div id="expenseModal" class="modal" style="display: none;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h3>Registrar Gasto</h3>
                            <span class="close">&times;</span>
                        </div>
                        <div class="modal-body">
                            <form id="expenseForm">
                                <div class="form-group">
                                    <label>Monto (RD$):</label>
                                    <input type="number" id="expenseAmount" step="0.01" required>
                                </div>
                                <div class="form-group">
                                    <label>Descripción:</label>
                                    <textarea id="expenseDescription" rows="3" required placeholder="Ej: Compra de café, material de oficina..."></textarea>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn-cancel">Cancelar</button>
                            <button type="button" class="btn-save" onclick="saveExpense()">Registrar</button>
                        </div>
                    </div>
                </div>

                <!-- Modal para cerrar caja -->
                <div id="closeModal" class="modal" style="display: none;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h3>Cerrar Caja</h3>
                            <span class="close">&times;</span>
                        </div>
                        <div class="modal-body">
                            <form id="closeForm">
                                <div class="form-group">
                                    <label>Monto en Efectivo (RD$):</label>
                                    <input type="number" id="closingAmount" step="0.01" required>
                                    <small>Dinero real que hay en la caja</small>
                                </div>
                                <div class="info-box">
                                    <p><strong>Efectivo Esperado:</strong> RD$ <?php echo number_format($status['expected'], 2); ?></p>
                                    <p id="differenceMessage"></p>
                                </div>
                                <div class="form-group">
                                    <label>Notas (opcional):</label>
                                    <textarea id="closingNotes" rows="3" placeholder="Observaciones al cerrar la caja"></textarea>
                                </div>
                            </form>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn-cancel">Cancelar</button>
                            <button type="button" class="btn-save" onclick="confirmClose()">Cerrar Caja</button>
                        </div>
                    </div>
                </div>

            <?php endif; ?>
        </div>
    </main>
</div>

<script>
    let cashierId = <?php echo $status['is_open'] ? $status['cashier']['id'] : 0; ?>;
    let expectedAmount = <?php echo $status['is_open'] ? $status['expected'] : 0; ?>;

    function showCloseModal() {
        document.getElementById('closeModal').style.display = 'flex';
        document.getElementById('closingAmount').value = '';
        document.getElementById('differenceMessage').innerHTML = '';
    }

    function confirmClose() {
        const amount = document.getElementById('closingAmount').value;
        const notes = document.getElementById('closingNotes').value;

        if (!amount || amount < 0) {
            alert('Por favor ingrese el monto en efectivo');
            return;
        }

        if (confirm('¿Está seguro de cerrar la caja? Esta acción no se puede deshacer.')) {
            fetch('/practicas/punto-venta/api/cash_api.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        action: 'close',
                        amount: amount,
                        notes: notes
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(`Caja cerrada exitosamente\nDiferencia: RD$ ${data.difference.toFixed(2)}`);
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error al cerrar la caja');
                });
        }
    }

    // Evento para calcular diferencia en tiempo real
    document.getElementById('closingAmount')?.addEventListener('input', function() {
        const actual = parseFloat(this.value);
        const expected = <?php echo $status['expected'] ?? 0; ?>;
        if (!isNaN(actual)) {
            const difference = actual - expected;
            const message = difference >= 0 ?
                `Sobrante: RD$ ${difference.toFixed(2)}` :
                `Faltante: RD$ ${Math.abs(difference).toFixed(2)}`;
            document.getElementById('differenceMessage').innerHTML = `<strong>Diferencia:</strong> ${message}`;
            document.getElementById('differenceMessage').style.color = difference >= 0 ? '#27ae60' : '#e74c3c';
        }
    });
</script>

<style>
    .cash-status {
        background: white;
        border-radius: 10px;
        padding: 30px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .cash-status.closed {
        border-left: 4px solid #e74c3c;
    }

    .cash-status.open {
        border-left: 4px solid #27ae60;
    }

    .status-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
    }

    .cash-status.closed .status-icon {
        background: #f8d7da;
        color: #e74c3c;
    }

    .cash-status.open .status-icon {
        background: #d4edda;
        color: #27ae60;
    }

    .status-info h2 {
        margin-bottom: 10px;
        color: #2c3e50;
    }

    .status-info p {
        color: #7f8c8d;
        margin: 5px 0;
    }

    .btn-large {
        padding: 12px 30px;
        font-size: 16px;
    }

    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin: 20px 0;
    }

    .action-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        cursor: pointer;
        transition: all 0.3s;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
    }

    .action-card i {
        font-size: 48px;
        color: #3498db;
        margin-bottom: 15px;
    }

    .action-card h3 {
        margin-bottom: 10px;
        color: #2c3e50;
    }

    .action-card p {
        color: #7f8c8d;
        font-size: 14px;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 15px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        padding: 10px;
        background: #f8f9fa;
        border-radius: 5px;
    }

    .info-box {
        background: #e8f5e9;
        padding: 15px;
        border-radius: 5px;
        margin: 15px 0;
    }

    .info-box p {
        margin: 5px 0;
    }
</style>

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>