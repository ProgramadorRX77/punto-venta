<?php
require_once __DIR__ . '/../../../controllers/ReportController.php';

$reportController = new ReportController();
$data = $reportController->getDashboardData();

$page_title = 'Dashboard de Reportes';
$extra_css = 'charts.css';
$extra_js = 'https://cdn.jsdelivr.net/npm/chart.js';

include_once __DIR__ . '/../../../includes/header.php';
?>

<div class="admin-container">
    <?php include_once __DIR__ . '/../sidebar.php'; ?>

    <main class="main-content">
        <header class="content-header">
            <h1>Dashboard de Reportes</h1>
            <div class="header-actions">
                <button onclick="window.location.href='sales.php'" class="btn-primary">
                    <i class="fas fa-chart-line"></i> Reporte de Ventas
                </button>
                <button onclick="window.location.href='products.php'" class="btn-secondary">
                    <i class="fas fa-box"></i> Productos
                </button>
                <button onclick="window.location.href='inventory.php'" class="btn-secondary">
                    <i class="fas fa-warehouse"></i> Inventario
                </button>
            </div>
        </header>

        <div class="content-body">
            <!-- Tarjetas de resumen -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-info">
                        <h3>RD$ <?php echo number_format($data['today']['total_amount'] ?? 0, 2); ?></h3>
                        <p>Ventas de Hoy</p>
                        <small><?php echo $data['today']['total_sales'] ?? 0; ?> transacciones</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $data['inventory']['total_products']; ?></h3>
                        <p>Productos Activos</p>
                        <small>Stock total: <?php echo $data['inventory']['total_stock']; ?></small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon danger">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $data['inventory']['low_stock_products']; ?></h3>
                        <p>Productos con Stock Bajo</p>
                        <small>Requieren atención</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    <div class="stat-info">
                        <h3>RD$ <?php echo number_format($data['inventory']['total_value'], 2); ?></h3>
                        <p>Valor del Inventario</p>
                        <small>Precio de venta</small>
                    </div>
                </div>
            </div>

            <!-- Gráficos -->
            <div class="charts-grid">
                <div class="chart-card">
                    <h3>Ventas Últimos 7 Días</h3>
                    <canvas id="weeklySalesChart"></canvas>
                </div>

                <div class="chart-card">
                    <h3>Ventas por Hora (Hoy)</h3>
                    <canvas id="hourlySalesChart"></canvas>
                </div>

                <div class="chart-card">
                    <h3>Productos Más Vendidos</h3>
                    <canvas id="topProductsChart"></canvas>
                </div>

                <div class="chart-card">
                    <h3>Ventas Mensuales</h3>
                    <canvas id="monthlySalesChart"></canvas>
                </div>
            </div>

            <!-- Tabla de stock bajo -->
            <?php if (!empty($data['low_stock'])): ?>
                <div class="alert-section">
                    <h3><i class="fas fa-exclamation-triangle"></i> Productos con Stock Bajo</h3>
                    <div class="table-responsive">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Código</th>
                                    <th>Producto</th>
                                    <th>Stock Actual</th>
                                    <th>Stock Mínimo</th>
                                    <th>Faltante</th>
                                    <th>Acción</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($data['low_stock'] as $product): ?>
                                    <tr>
                                        <td><?php echo $product['code']; ?></td>
                                        <td><?php echo $product['name']; ?></td>
                                        <td class="stock-low"><?php echo $product['stock']; ?></td>
                                        <td><?php echo $product['min_stock']; ?></td>
                                        <td><?php echo $product['shortage']; ?></td>
                                        <td>
                                            <a href="../products/edit.php?id=<?php echo $product['id']; ?>" class="btn-small">
                                                Actualizar Stock
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Top clientes -->
            <div class="recent-section">
                <h3>Top 5 Productos Más Vendidos</h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Producto</th>
                                <th>Cantidad Vendida</th>
                                <th>Total Vendido</th>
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
    // Datos para gráficos
    const weeklySales = <?php echo json_encode($data['weekly_sales']); ?>;
    const hourlySales = <?php echo json_encode($data['sales_by_hour']); ?>;
    const topProducts = <?php echo json_encode($data['top_products']); ?>;
    const monthlySales = <?php echo json_encode($data['monthly']); ?>;

    // Gráfico de ventas semanales
    if (weeklySales.length > 0) {
        const ctx1 = document.getElementById('weeklySalesChart').getContext('2d');
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: weeklySales.map(item => new Date(item.date).toLocaleDateString('es-DO')),
                datasets: [{
                    label: 'Ventas (RD$)',
                    data: weeklySales.map(item => item.total_amount),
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

    // Gráfico de ventas por hora
    if (hourlySales.length > 0) {
        const hours = Array.from({
            length: 24
        }, (_, i) => i);
        const salesByHour = {};
        hourlySales.forEach(item => {
            salesByHour[item.hour] = item.total_amount;
        });

        const ctx2 = document.getElementById('hourlySalesChart').getContext('2d');
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: hours.map(h => `${h}:00`),
                datasets: [{
                    label: 'Ventas (RD$)',
                    data: hours.map(h => salesByHour[h] || 0),
                    backgroundColor: '#27ae60',
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    }

    // Gráfico de productos más vendidos
    if (topProducts.length > 0) {
        const ctx3 = document.getElementById('topProductsChart').getContext('2d');
        new Chart(ctx3, {
            type: 'bar',
            data: {
                labels: topProducts.map(p => p.name.length > 20 ? p.name.substring(0, 20) + '...' : p.name),
                datasets: [{
                    label: 'Cantidad Vendida',
                    data: topProducts.map(p => p.total_quantity),
                    backgroundColor: '#f39c12',
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                indexAxis: 'y',
                plugins: {
                    legend: {
                        position: 'top',
                    }
                }
            }
        });
    }

    // Gráfico de ventas mensuales
    if (monthlySales.length > 0) {
        const months = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        const salesByMonth = {};
        monthlySales.forEach(item => {
            salesByMonth[item.month - 1] = item.total_amount;
        });

        const ctx4 = document.getElementById('monthlySalesChart').getContext('2d');
        new Chart(ctx4, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Ventas Mensuales (RD$)',
                    data: months.map((_, i) => salesByMonth[i] || 0),
                    borderColor: '#e74c3c',
                    backgroundColor: 'rgba(231, 76, 60, 0.1)',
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
    .header-actions {
        display: flex;
        gap: 10px;
    }

    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
        gap: 20px;
        margin: 20px 0;
    }

    .chart-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .chart-card h3 {
        margin-bottom: 20px;
        color: #2c3e50;
        font-size: 16px;
    }

    .chart-card canvas {
        max-height: 300px;
    }

    .alert-section {
        background: white;
        border-radius: 10px;
        padding: 20px;
        margin: 20px 0;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .alert-section h3 {
        margin-bottom: 20px;
        color: #e74c3c;
    }

    .alert-section h3 i {
        margin-right: 10px;
    }

    .stock-low {
        color: #e74c3c;
        font-weight: bold;
    }

    .btn-small {
        padding: 5px 10px;
        background: #3498db;
        color: white;
        text-decoration: none;
        border-radius: 3px;
        font-size: 12px;
    }

    .stat-icon.success {
        background: #27ae60;
    }

    .stat-icon.warning {
        background: #f39c12;
    }

    .stat-icon.danger {
        background: #e74c3c;
    }

    .stat-icon.primary {
        background: #3498db;
    }

    @media (max-width: 768px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }

        .chart-card canvas {
            max-height: 250px;
        }
    }
</style>

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>