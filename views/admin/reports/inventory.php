<?php
require_once __DIR__ . '/../../../controllers/ReportController.php';

$reportController = new ReportController();
$data = $reportController->getInventoryReport();

$page_title = 'Reporte de Inventario';

include_once __DIR__ . '/../../../includes/header.php';
?>

<div class="admin-container">
    <?php include_once __DIR__ . '/../sidebar.php'; ?>

    <main class="main-content">
        <header class="content-header">
            <h1>Reporte de Inventario</h1>
            <div class="header-actions">
                <a href="export.php?type=inventory" class="btn-success">
                    <i class="fas fa-file-excel"></i> Exportar a Excel
                </a>
            </div>
        </header>

        <div class="content-body">
            <!-- Resumen -->
            <div class="summary-cards">
                <div class="summary-card">
                    <h4>Total Productos</h4>
                    <p class="value"><?php echo $data['summary']['total_products']; ?></p>
                </div>
                <div class="summary-card">
                    <h4>Total Unidades en Stock</h4>
                    <p class="value"><?php echo $data['summary']['total_stock']; ?></p>
                </div>
                <div class="summary-card">
                    <h4>Valor del Inventario</h4>
                    <p class="value">RD$ <?php echo number_format($data['summary']['total_value'], 2); ?></p>
                </div>
                <div class="summary-card warning">
                    <h4>Productos con Stock Bajo</h4>
                    <p class="value"><?php echo $data['summary']['low_stock_products']; ?></p>
                </div>
                <div class="summary-card danger">
                    <h4>Productos Agotados</h4>
                    <p class="value"><?php echo $data['summary']['out_of_stock']; ?></p>
                </div>
            </div>

            <!-- Productos con Stock Bajo -->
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
                                    <th>Valor en Stock</th>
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
                                        <td>RD$ <?php echo number_format($product['stock'] * $product['price'], 2); ?></td>
                                        <td>
                                            <a href="../products/edit.php?id=<?php echo $product['id']; ?>" class="btn-small">
                                                Actualizar
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Últimos Movimientos -->
            <div class="data-card">
                <h3>Últimos Movimientos de Inventario</h3>
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Fecha</th>
                                <th>Producto</th>
                                <th>Tipo</th>
                                <th>Cantidad</th>
                                <th>Motivo</th>
                                <th>Usuario</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['movements'] as $movement): ?>
                                <tr>
                                    <td><?php echo date('d/m/Y H:i', strtotime($movement['created_at'])); ?></td>
                                    <td><?php echo $movement['product_code'] . ' - ' . $movement['product_name']; ?></td>
                                    <td>
                                        <span class="movement-type <?php echo $movement['type']; ?>">
                                            <?php
                                            echo $movement['type'] == 'entry' ? 'Entrada' : ($movement['type'] == 'exit' ? 'Salida' : 'Ajuste');
                                            ?>
                                        </span>
                                    </td>
                                    <td class="<?php echo $movement['quantity'] > 0 ? 'positive' : 'negative'; ?>">
                                        <?php echo $movement['quantity'] > 0 ? '+' : ''; ?><?php echo $movement['quantity']; ?>
                                    </td>
                                    <td><?php echo $movement['reason']; ?></td>
                                    <td><?php echo $movement['user_name']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>

<style>
    .summary-card.warning .value {
        color: #f39c12;
    }

    .summary-card.danger .value {
        color: #e74c3c;
    }

    .movement-type {
        padding: 3px 8px;
        border-radius: 3px;
        font-size: 12px;
        font-weight: 500;
    }

    .movement-type.entry {
        background: #d4edda;
        color: #155724;
    }

    .movement-type.exit {
        background: #f8d7da;
        color: #721c24;
    }

    .movement-type.adjustment {
        background: #fff3cd;
        color: #856404;
    }

    .positive {
        color: #27ae60;
        font-weight: bold;
    }

    .negative {
        color: #e74c3c;
        font-weight: bold;
    }
</style>

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>