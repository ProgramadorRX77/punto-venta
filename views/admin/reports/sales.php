<?php
require_once __DIR__ . '/../../../controllers/ReportController.php';

$reportController = new ReportController();

// Obtener fechas del filtro
$startDate = $_GET['start_date'] ?? date('Y-m-d', strtotime('-30 days'));
$endDate = $_GET['end_date'] ?? date('Y-m-d');

$data = $reportController->getSalesReport($startDate, $endDate);

$page_title = 'Reporte de Ventas';
$extra_css = 'charts.css';
$extra_js = 'https://cdn.jsdelivr.net/npm/chart.js';

include_once __DIR__ . '/../../../includes/header.php';
?>

<div class="admin-container">
    <?php include_once __DIR__ . '/../sidebar.php'; ?>

    <main class="main-content">
        <header class="content-header">
            <h1>Reporte de Ventas</h1>
            <div class="header-actions">
                <a href="export.php?type=sales&start=<?php echo $startDate; ?>&end=<?php echo $endDate; ?>"
                    class="btn-success">
                    <i class="fas fa-file-excel"></i> Exportar a Excel
                </a>
                <a href="export.php?type=sales_pdf&start=<?php echo $startDate; ?>&end=<?php echo $endDate; ?>"
                    class="btn-danger">
                    <i class="fas fa-file-pdf"></i> Exportar a PDF
                </a>
            </div>
        </header>

        <div class="content-body">
            <!-- Filtros -->
            <div class="filter-section">
                <form method="GET" action="" class="filter-form">
                    <div class="form-group">
                        <label>Fecha Inicio:</label>
                        <input type="date" name="start_date" value="<?php echo $startDate; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Fecha Fin:</label>
                        <input type="date" name="end_date" value="<?php echo $endDate; ?>" required>
                    </div>
                    <button type="submit" class="btn-primary">
                        <i class="fas fa-search"></i> Filtrar
                    </button>
                </form>
            </div>

            <!-- Resumen -->
            <div class="summary-cards">
                <div class="summary-card">
                    <h4>Total Ventas</h4>
                    <p class="value"><?php echo $data['summary']['total_sales']; ?></p>
                </div>
                <div class="summary-card">
                    <h4>Monto Total</h4>
                    <p class="value">RD$ <?php echo number_format($data['summary']['total_amount'], 2); ?></p>
                </div>
                <div class="summary-card">
                    <h4>Ticket Promedio</h4>
                    <p class="value">RD$ <?php echo number_format($data['summary']['average_ticket'], 2); ?></p>
                </div>
            </div>

            <!-- Gráfico de ventas -->
            <div class="chart-card">
                <h3>Evolución de Ventas</h3>
                <canvas id="salesChart"></canvas>
            </div>

            <!-- Tabla de ventas diarias -->
            <div class="data-card">
                <h3>Ventas Diarias</h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>N° Ventas</th>
                                <th>Monto Total</th>
                                <th>Ticket Promedio</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['sales'] as $sale): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y', strtotime($sale['date'])); ?></td>
                                    <td><?php echo $sale['total_sales']; ?></td>
                                    <td>RD$ <?php echo number_format($sale['total_amount'], 2); ?></td>
                                    <td>RD$ <?php echo number_format($sale['average_ticket'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Ventas por vendedor -->
            <div class="data-card">
                <h3>Ventas por Vendedor</h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Vendedor</th>
                                <th>N° Ventas</th>
                                <th>Monto Total</th>
                                <th>Ticket Promedio</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['sales_by_user'] as $user): ?>
                                <tr>
                                    <td><?php echo $user['full_name']; ?></td>
                                    <td><?php echo $user['total_sales']; ?></td>
                                    <td>RD$ <?php echo number_format($user['total_amount'], 2); ?></td>
                                    <td>RD$ <?php echo number_format($user['average_ticket'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Top productos -->
            <div class="data-card">
                <h3>Productos Más Vendidos</h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Cantidad</th>
                                <th>Monto</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['top_products'] as $product): ?>
                                <tr>
                                    <td><?php echo $product['code']; ?></td>
                                    <td><?php echo $product['name']; ?></td>
                                    <td><?php echo $product['total_quantity']; ?></td>
                                    <td>RD$ <?php echo number_format($product['total_amount'], 2); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<script>
    const salesData = <?php echo json_encode($data['sales']); ?>;

    if (salesData.length > 0) {
        const ctx = document.getElementById('salesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: salesData.map(item => new Date(item.date).toLocaleDateString('es-DO')),
                datasets: [{
                    label: 'Ventas (RD$)',
                    data: salesData.map(item => item.total_amount),
                    borderColor: '#27ae60',
                    backgroundColor: 'rgba(39, 174, 96, 0.1)',
                    tension: 0.4,
                    fill: true
                }, {
                    label: 'Ticket Promedio (RD$)',
                    data: salesData.map(item => item.average_ticket),
                    borderColor: '#3498db',
                    backgroundColor: 'rgba(52, 152, 219, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });
    }
</script>

<style>
    .filter-section {
        background: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .filter-form {
        display: flex;
        gap: 15px;
        align-items: flex-end;
    }

    .filter-form .form-group {
        margin: 0;
    }

    .filter-form label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
    }

    .filter-form input {
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
    }

    .summary-cards {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 20px;
    }

    .summary-card {
        background: white;
        padding: 20px;
        border-radius: 10px;
        text-align: center;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .summary-card h4 {
        color: #7f8c8d;
        margin-bottom: 10px;
        font-size: 14px;
    }

    .summary-card .value {
        font-size: 28px;
        font-weight: bold;
        color: #2c3e50;
    }

    .chart-card,
    .data-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .chart-card h3,
    .data-card h3 {
        margin-bottom: 20px;
        color: #2c3e50;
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
</style>

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>