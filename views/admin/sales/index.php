<?php
require_once __DIR__ . '/../../../controllers/SaleController.php';



// Verificar si es una solicitud de exportación
if (isset($_GET['export']) && $_GET['export'] == 1) {
    $saleController = new SaleController();
    $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : null;
    $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : null;
    $saleController->export($startDate, $endDate);
    exit();
}



$saleController = new SaleController();
$data = $saleController->index();

$page_title = 'Gestión de Ventas';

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
                <h1>Gestión de Ventas</h1>
            </div>
            <div class="user-info">
                <span class="user-name"><?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
                <div class="user-avatar">
                    <?php echo strtoupper(substr($_SESSION['full_name'], 0, 1)); ?>
                </div>
            </div>
        </div>

        <div class="content-area">
            <!-- Tarjetas de Resumen -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $data['summary']['total_sales'] ?? 0; ?></h3>
                        <p>Total Ventas</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-info">
                        <h3>RD$ <?php echo number_format($data['summary']['total_amount'] ?? 0, 2); ?></h3>
                        <p>Monto Total</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div class="stat-info">
                        <h3>RD$ <?php echo number_format($data['summary']['average_ticket'] ?? 0, 2); ?></h3>
                        <p>Ticket Promedio</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $data['summary']['sales_with_client'] ?? 0; ?></h3>
                        <p>Ventas con Cliente</p>
                    </div>
                </div>
            </div>

            <!-- Filtros -->
            <div class="data-card">
                <h3><i class="fas fa-filter"></i> Filtros de Búsqueda</h3>
                <form method="GET" action="" class="filter-form">
                    <div class="filter-row">
                        <div class="filter-group">
                            <label>Buscar:</label>
                            <input type="text" name="search" placeholder="Factura, vendedor, cliente..."
                                value="<?php echo htmlspecialchars($data['search']); ?>">
                        </div>
                        <div class="filter-group">
                            <label>Fecha Inicio:</label>
                            <input type="date" name="start_date" value="<?php echo $data['startDate']; ?>">
                        </div>
                        <div class="filter-group">
                            <label>Fecha Fin:</label>
                            <input type="date" name="end_date" value="<?php echo $data['endDate']; ?>">
                        </div>
                        <div class="filter-group">
                            <label>&nbsp;</label>
                            <button type="submit" class="btn-primary">
                                <i class="fas fa-search"></i> Filtrar
                            </button>
                        </div>
                        <div class="header-actions">
                            <a href="?export=1&start_date=<?php echo $data['startDate']; ?>&end_date=<?php echo $data['endDate']; ?>"
                                class="btn-success">
                                <i class="fas fa-file-excel"></i> Exportar a Excel
                            </a>
                            <a href="?export_pdf=1&start_date=<?php echo $data['startDate']; ?>&end_date=<?php echo $data['endDate']; ?>"
                                class="btn-danger">
                                <i class="fas fa-file-pdf"></i> Exportar a PDF
                            </a>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Tabla de Ventas -->
            <div class="data-card">
                <h3><i class="fas fa-list"></i> Listado de Ventas</h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Factura</th>
                                <th>Fecha</th>
                                <th>Vendedor</th>
                                <th>Cliente</th>
                                <th>Subtotal</th>
                                <th>ITBIS</th>
                                <th>Total</th>
                                <th>Método Pago</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                        </thead>
                        <tbody>
                            <?php if (empty($data['sales'])): ?>
                                <tr>
                                    <td colspan="10" class="text-center">
                                        <i class="fas fa-info-circle"></i> No hay ventas registradas
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($data['sales'] as $sale): ?>
                                    <tr class="<?php echo $sale['is_void'] ? 'voided-sale' : ''; ?>">
                                        <td>
                                            <strong><?php echo $sale['invoice_number']; ?></strong>
                                        </td>
                                        <td><?php echo date('d/m/Y H:i', strtotime($sale['created_at'])); ?></td>
                                        <td><?php echo htmlspecialchars($sale['user_name']); ?></td>
                                        <td>
                                            <?php if ($sale['client_name']): ?>
                                                <strong><?php echo htmlspecialchars($sale['client_name']); ?></strong>
                                                <br><small>RNC: <?php echo $sale['client_rnc'] ?? 'N/A'; ?></small>
                                            <?php else: ?>
                                                <span class="badge badge-info">Consumidor Final</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>RD$ <?php echo number_format($sale['subtotal'], 2); ?></td>
                                        <td>RD$ <?php echo number_format($sale['tax'], 2); ?></td>
                                        <td class="total-amount">
                                            <strong>RD$ <?php echo number_format($sale['total'], 2); ?></strong>
                                        </td>
                                        <td>
                                            <?php
                                            $paymentClass = '';
                                            $paymentIcon = '';
                                            switch ($sale['payment_method']) {
                                                case 'cash':
                                                    $paymentClass = 'badge-success';
                                                    $paymentIcon = 'fa-money-bill-wave';
                                                    break;
                                                case 'card':
                                                    $paymentClass = 'badge-info';
                                                    $paymentIcon = 'fa-credit-card';
                                                    break;
                                                case 'transfer':
                                                    $paymentClass = 'badge-warning';
                                                    $paymentIcon = 'fa-exchange-alt';
                                                    break;
                                            }
                                            ?>
                                            <span class="badge <?php echo $paymentClass; ?>">
                                                <i class="fas <?php echo $paymentIcon; ?>"></i>
                                                <?php echo $sale['payment_method'] == 'cash' ? 'Efectivo' : ($sale['payment_method'] == 'card' ? 'Tarjeta' : 'Transferencia'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php if ($sale['is_void']): ?>
                                                <span class="badge badge-danger">
                                                    <i class="fas fa-ban"></i> Anulada
                                                </span>
                                            <?php else: ?>
                                                <span class="badge badge-success">
                                                    <i class="fas fa-check-circle"></i> Válida
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="actions">
                                            <button onclick="viewSale(<?php echo $sale['id']; ?>)"
                                                class="btn-icon btn-view" title="Ver Detalle">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <?php if (!$sale['is_void']): ?>
                                                <button onclick="voidSale(<?php echo $sale['id']; ?>, '<?php echo $sale['invoice_number']; ?>')"
                                                    class="btn-icon btn-delete" title="Anular Venta">
                                                    <i class="fas fa-ban"></i>
                                                </button>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <?php if ($data['totalPages'] > 1): ?>
                    <div class="pagination">
                        <?php for ($i = 1; $i <= $data['totalPages']; $i++): ?>
                            <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($data['search']); ?>&start_date=<?php echo $data['startDate']; ?>&end_date=<?php echo $data['endDate']; ?>"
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

<!-- Modal para ver detalle de venta -->
<div id="saleModal" class="modal" style="display: none;">
    <div class="modal-content" style="max-width: 800px;">
        <div class="modal-header">
            <h3>Detalle de Venta</h3>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body" id="saleDetails">
            <!-- Detalles se cargarán aquí -->
            <div style="text-align: center; padding: 40px;">
                <i class="fas fa-spinner fa-spin"></i> Cargando...
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-secondary" onclick="printTicket()">
                <i class="fas fa-print"></i> Imprimir
            </button>
            <button type="button" class="btn-cancel">Cerrar</button>
        </div>
    </div>
</div>

<!-- Modal para anular venta -->
<div id="voidModal" class="modal" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Anular Venta</h3>
            <span class="close">&times;</span>
        </div>
        <div class="modal-body">
            <p>¿Está seguro de anular esta venta?</p>
            <p><strong>Factura: <span id="voidInvoice"></span></strong></p>
            <div class="form-group">
                <label>Motivo de anulación:</label>
                <textarea id="voidReason" rows="3" class="form-control" placeholder="Ej: Error en producto, devolución, etc." required></textarea>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-cancel">Cancelar</button>
            <button type="button" class="btn-danger" onclick="confirmVoid()">Anular Venta</button>
        </div>
    </div>
</div>

<style>
    .filter-form {
        margin-top: 10px;
    }

    .filter-row {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        align-items: flex-end;
    }

    .filter-group {
        flex: 1;
        min-width: 150px;
    }

    .filter-group label {
        display: block;
        margin-bottom: 5px;
        font-size: 12px;
        color: #7f8c8d;
    }

    .filter-group input {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 6px;
    }

    .total-amount {
        font-weight: bold;
        color: #27ae60;
    }

    .voided-sale {
        opacity: 0.7;
        background: #f8f9fa;
    }

    .voided-sale .total-amount {
        color: #95a5a6;
        text-decoration: line-through;
    }

    .stat-icon.purple {
        background: rgba(155, 89, 182, 0.1);
        color: #9b59b6;
    }

    .sale-detail-header {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .sale-detail-row {
        display: flex;
        justify-content: space-between;
        margin-bottom: 10px;
    }

    .sale-detail-items {
        margin-top: 20px;
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
    }

    .items-table th,
    .items-table td {
        padding: 10px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    .items-table th {
        background: #f8f9fa;
        font-weight: 600;
    }

    .sale-total {
        margin-top: 20px;
        text-align: right;
        padding-top: 15px;
        border-top: 2px solid #eee;
    }

    .btn-view {
        background: #3498db;
        color: white;
    }

    .btn-view:hover {
        background: #2980b9;
    }

    .btn-danger {
        background: #e74c3c;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    .btn-danger:hover {
        background: #c0392b;
    }

    .text-center {
        text-align: center;
    }


    .btn-success {
        background: #27ae60;
        color: white;
        padding: 8px 15px;
        border-radius: 5px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-danger {
        background: #e74c3c;
        color: white;
        padding: 8px 15px;
        border-radius: 5px;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-success:hover {
        background: #229954;
    }

    .btn-danger:hover {
        background: #c0392b;
    }
</style>

<script>
    let currentSaleId = null;
    let saleData = null;

    function viewSale(id) {
        currentSaleId = id;
        $('#saleModal').show();

        $.ajax({
            url: '../../../api/sales_api.php',
            method: 'GET',
            data: {
                action: 'get_sale',
                id: id
            },
            success: function(data) {
                saleData = data;
                displaySaleDetails(data);
            },
            error: function() {
                $('#saleDetails').html('<div style="text-align: center; padding: 40px; color: red;">Error al cargar los detalles</div>');
            }
        });
    }

    function displaySaleDetails(sale) {
        const itemsHtml = sale.items.map(item => `
        <tr>
            <td>${item.product_code}</td>
            <td>${item.product_name}</td>
            <td>${item.quantity}</td>
            <td>RD$ ${parseFloat(item.price).toFixed(2)}</td>
            <td>RD$ ${parseFloat(item.subtotal).toFixed(2)}</td>
        </tr>
    `).join('');

        const html = `
        <div class="sale-detail-header">
            <div class="sale-detail-row">
                <span><strong>Factura:</strong> ${sale.invoice_number}</span>
                <span><strong>Fecha:</strong> ${new Date(sale.created_at).toLocaleString()}</span>
            </div>
            <div class="sale-detail-row">
                <span><strong>Vendedor:</strong> ${sale.user_name}</span>
                <span><strong>Método Pago:</strong> ${sale.payment_method == 'cash' ? 'Efectivo' : (sale.payment_method == 'card' ? 'Tarjeta' : 'Transferencia')}</span>
            </div>
            <div class="sale-detail-row">
                <span><strong>Cliente:</strong> ${sale.client_name || 'Consumidor Final'}</span>
                ${sale.client_rnc ? `<span><strong>RNC:</strong> ${sale.client_rnc}</span>` : ''}
            </div>
            ${sale.client_phone ? `<div class="sale-detail-row"><span><strong>Teléfono:</strong> ${sale.client_phone}</span></div>` : ''}
            ${sale.client_email ? `<div class="sale-detail-row"><span><strong>Email:</strong> ${sale.client_email}</span></div>` : ''}
        </div>
        
        <div class="sale-detail-items">
            <h4>Productos</h4>
            <table class="items-table">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Subtotal</th>
                    </thead>
                    <tbody>
                        ${itemsHtml}
                    </tbody>
                </table>
            </div>
            
            <div class="sale-total">
                <p><strong>Subtotal:</strong> RD$ ${parseFloat(sale.subtotal).toFixed(2)}</p>
                <p><strong>ITBIS (18%):</strong> RD$ ${parseFloat(sale.tax).toFixed(2)}</p>
                <p><strong style="font-size: 18px;">Total:</strong> <strong style="font-size: 18px; color: #27ae60;">RD$ ${parseFloat(sale.total).toFixed(2)}</strong></p>
            </div>
    `;

        $('#saleDetails').html(html);
    }

    function voidSale(id, invoice) {
        currentSaleId = id;
        $('#voidInvoice').text(invoice);
        $('#voidModal').show();
    }

    function confirmVoid() {
        const reason = $('#voidReason').val();

        if (!reason) {
            alert('Por favor ingrese el motivo de la anulación');
            return;
        }

        $.ajax({
            url: '../../../api/sales_api.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                action: 'void',
                id: currentSaleId,
                reason: reason
            }),
            success: function(response) {
                if (response.success) {
                    alert('Venta anulada exitosamente');
                    location.reload();
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function() {
                alert('Error al anular la venta');
            }
        });
    }

    function printTicket() {
        if (!saleData) return;

        const printContent = document.getElementById('saleDetails').innerHTML;
        const originalContent = document.body.innerHTML;

        document.body.innerHTML = `
        <div style="padding: 20px; font-family: monospace;">
            ${printContent}
        </div>
    `;

        window.print();
        document.body.innerHTML = originalContent;
        location.reload();
    }

    // Cerrar modales
    $('.close, .btn-cancel').click(function() {
        $('.modal').hide();
    });

    window.onclick = function(event) {
        if (event.target.classList.contains('modal')) {
            event.target.style.display = 'none';
        }
    }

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