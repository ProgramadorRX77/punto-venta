<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background: #27ae60;
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }

        .content {
            background: #f9f9f9;
            padding: 20px;
            border: 1px solid #ddd;
            border-top: none;
            border-radius: 0 0 5px 5px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin: 20px 0;
        }

        .stat-card {
            background: white;
            padding: 15px;
            border-radius: 5px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #27ae60;
        }

        .stat-label {
            font-size: 12px;
            color: #777;
            margin-top: 5px;
        }

        .product-list {
            margin: 20px 0;
        }

        .product-item {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>📊 Reporte Diario</h1>
            <p><?php echo $data['date']; ?></p>
        </div>
        <div class="content">
            <p>Estimado administrador,</p>
            <p>A continuación se muestra el resumen de actividades del día de hoy:</p>

            <div class="stats">
                <div class="stat-card">
                    <div class="stat-value"><?php echo $data['sales']['total']; ?></div>
                    <div class="stat-label">Total Ventas</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value">RD$ <?php echo number_format($data['sales']['amount'], 2); ?></div>
                    <div class="stat-label">Monto Total</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?php echo count($data['low_stock']); ?></div>
                    <div class="stat-label">Productos con Stock Bajo</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value"><?php echo count($data['top_products']); ?></div>
                    <div class="stat-label">Productos Más Vendidos</div>
                </div>
            </div>

            <?php if (!empty($data['top_products'])): ?>
                <h3>🏆 Productos Más Vendidos</h3>
                <div class="product-list">
                    <?php foreach (array_slice($data['top_products'], 0, 5) as $product): ?>
                        <div class="product-item">
                            <strong><?php echo htmlspecialchars($product['name']); ?></strong><br>
                            <small>Código: <?php echo $product['code']; ?> | Precio: RD$ <?php echo number_format($product['price'], 2); ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($data['low_stock'])): ?>
                <h3>⚠️ Productos con Stock Bajo</h3>
                <div class="product-list">
                    <?php foreach (array_slice($data['low_stock'], 0, 10) as $product): ?>
                        <div class="product-item">
                            <strong><?php echo htmlspecialchars($product['name']); ?></strong><br>
                            <small>Stock actual: <?php echo $product['stock']; ?> / Mínimo: <?php echo $product['min_stock']; ?></small>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <div class="footer">
                <p>Este es un reporte automático del Sistema de Ferretería.<br>
                    Para más detalles, acceda al panel de administración.</p>
                <p><?php echo date('d/m/Y H:i:s'); ?></p>
            </div>
        </div>
    </div>
</body>

</html>