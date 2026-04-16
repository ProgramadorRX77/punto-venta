<?php
require_once __DIR__ . '/../../../controllers/ReportController.php';
require_once __DIR__ . '/../../../models/Product.php';

$reportController = new ReportController();
$data = $reportController->getDashboardData();

$page_title = 'Dashboard de Reportes';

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
                <h1>Dashboard de Reportes</h1>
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
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div class="stat-info">
                        <h3>RD$ <?php echo number_format($data['today']['total_amount'], 2); ?></h3>
                        <p>Ventas de Hoy</p>
                        <small><?php echo $data['today']['total_sales']; ?> transacciones</small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $data['inventory']['total_products']; ?></h3>
                        <p>Productos Activos</p>
                        <small>Stock total: <?php echo $data['inventory']['total_stock']; ?></small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo $data['inventory']['low_stock_products']; ?></h3>
                        <p>Productos con Stock Bajo</p>
                        <small>Requieren atención</small>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon purple">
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
                    <h3><i class="fas fa-chart-line"></i> Ventas Últimos 7 Días</h3>
                    <canvas id="weeklySalesChart"></canvas>
                    <?php if (empty($data['weekly_sales'])): ?>
                        <div class="no-data">No hay datos de ventas en los últimos 7 días</div>
                    <?php endif; ?>
                </div>

                <div class="chart-card">
                    <h3><i class="fas fa-clock"></i> Ventas por Hora (Hoy)</h3>
                    <canvas id="hourlySalesChart"></canvas>
                    <?php if (empty($data['sales_by_hour'])): ?>
                        <div class="no-data">No hay ventas registradas hoy</div>
                    <?php endif; ?>
                </div>

                <div class="chart-card">
                    <h3><i class="fas fa-trophy"></i> Productos Más Vendidos</h3>
                    <canvas id="topProductsChart"></canvas>
                    <?php if (empty($data['top_products'])): ?>
                        <div class="no-data">No hay productos vendidos</div>
                    <?php endif; ?>
                </div>

                <div class="chart-card">
                    <h3><i class="fas fa-calendar-alt"></i> Ventas Mensuales</h3>
                    <canvas id="monthlySalesChart"></canvas>
                    <?php if (empty($data['monthly'])): ?>
                        <div class="no-data">No hay datos de ventas mensuales</div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tabla de stock bajo -->
            <?php if (!empty($data['low_stock'])): ?>
                <div class="data-card">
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
                                        <td><?php echo htmlspecialchars($product['name']); ?></td>
                                        <td class="stock-low"><?php echo $product['stock']; ?></td>
                                        <td><?php echo $product['min_stock']; ?></td>
                                        <td><?php echo $product['shortage']; ?></td>
                                        <td>
                                            <a href="../products/edit.php?id=<?php echo $product['id']; ?>"
                                                class="btn-small">Actualizar</a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        display: flex;
        align-items: center;
        gap: 15px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }

    .stat-icon.blue {
        background: #eff6ff;
        color: #3b82f6;
    }

    .stat-icon.green {
        background: #ecfdf5;
        color: #10b981;
    }

    .stat-icon.orange {
        background: #fff7ed;
        color: #f59e0b;
    }

    .stat-icon.purple {
        background: #f5f3ff;
        color: #8b5cf6;
    }

    .stat-info h3 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 5px;
        color: #1e293b;
    }

    .stat-info p {
        color: #64748b;
        font-size: 14px;
    }

    .stat-info small {
        font-size: 11px;
        color: #94a3b8;
    }

    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }

    .chart-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .chart-card h3 {
        margin-bottom: 20px;
        color: #1e293b;
        font-size: 16px;
    }

    .chart-card h3 i {
        margin-right: 8px;
        color: #3b82f6;
    }

    .chart-card canvas {
        max-height: 300px;
        width: 100%;
    }

    .no-data {
        text-align: center;
        padding: 40px;
        color: #94a3b8;
        font-size: 14px;
    }

    .data-card {
        background: white;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 25px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
    }

    .data-card h3 {
        margin-bottom: 20px;
        color: #1e293b;
        font-size: 18px;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
    }

    .data-table th,
    .data-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #e2e8f0;
    }

    .data-table th {
        background: #f8fafc;
        font-weight: 600;
    }

    .stock-low {
        color: #ef4444;
        font-weight: bold;
    }

    .btn-small {
        background: #3b82f6;
        color: white;
        padding: 5px 10px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 12px;
    }

    @media (max-width: 768px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Datos para gráficos
    const weeklySales = <?php echo json_encode($data['weekly_sales']); ?>;
    const hourlySales = <?php echo json_encode($data['sales_by_hour']); ?>;
    const topProducts = <?php echo json_encode($data['top_products']); ?>;
    const monthlySales = <?php echo json_encode($data['monthly']); ?>;

    // Gráfico de ventas semanales
    if (weeklySales.length > 0) {
        const ctx = document.getElementById('weeklySalesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: weeklySales.map(item => new Date(item.date).toLocaleDateString('es-DO')),
                datasets: [{
                    label: 'Ventas (RD$)',
                    data: weeklySales.map(item => item.total_amount),
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true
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

        const ctx = document.getElementById('hourlySalesChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: hours.map(h => `${h}:00`),
                datasets: [{
                    label: 'Ventas (RD$)',
                    data: hours.map(h => salesByHour[h] || 0),
                    backgroundColor: '#10b981',
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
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
        const ctx = document.getElementById('topProductsChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: topProducts.map(p => p.name.length > 20 ? p.name.substring(0, 20) + '...' : p.name),
                datasets: [{
                    label: 'Cantidad Vendida',
                    data: topProducts.map(p => p.total_quantity),
                    backgroundColor: '#f59e0b',
                    borderRadius: 5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                indexAxis: 'y'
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

        const ctx = document.getElementById('monthlySalesChart').getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Ventas Mensuales (RD$)',
                    data: months.map((_, i) => salesByMonth[i] || 0),
                    borderColor: '#ef4444',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true
            }
        });
    }

    // Si no hay datos, mostrar mensajes en los canvas
    if (weeklySales.length === 0) {
        document.getElementById('weeklySalesChart').style.display = 'none';
    }
    if (hourlySales.length === 0) {
        document.getElementById('hourlySalesChart').style.display = 'none';
    }
    if (topProducts.length === 0) {
        document.getElementById('topProductsChart').style.display = 'none';
    }
    if (monthlySales.length === 0) {
        document.getElementById('monthlySalesChart').style.display = 'none';
    }

    // Toggle sidebar
    const menuToggle = document.getElementById('menuToggle');
    const sidebar = document.getElementById('sidebar');
    if (menuToggle) {
        menuToggle.addEventListener('click', () => sidebar.classList.toggle('active'));
    }
</script>

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>