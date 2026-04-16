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
            background: #e74c3c;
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

        .product-list {
            margin: 20px 0;
            padding: 0;
            list-style: none;
        }

        .product-item {
            padding: 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
        }

        .product-item:last-child {
            border-bottom: none;
        }

        .stock-low {
            color: #e74c3c;
            font-weight: bold;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }

        .button {
            display: inline-block;
            padding: 10px 20px;
            background: #3498db;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>⚠️ Alerta de Stock Bajo</h1>
        </div>
        <div class="content">
            <p>Estimado administrador,</p>
            <p>Se han detectado <strong><?php echo count($products); ?></strong> productos con stock bajo que requieren
                su atención:</p>

            <div class="product-list">
                <?php foreach ($products as $product): ?>
                    <div class="product-item">
                        <span><strong><?php echo htmlspecialchars($product['name']); ?></strong><br>
                            <small>Código: <?php echo $product['code']; ?></small></span>
                        <span class="stock-low">Stock: <?php echo $product['stock']; ?> / Mínimo:
                            <?php echo $product['min_stock']; ?></span>
                    </div>
                <?php endforeach; ?>
            </div>

            <p>Le recomendamos revisar el inventario y realizar un pedido a proveedores lo antes posible.</p>

            <a href="http://localhost/practicas/punto-venta/views/admin/products/index.php" class="button">
                Ver Inventario
            </a>

            <div class="footer">
                <p>Este es un mensaje automático del Sistema de Punto de venta.<br>
                    Por favor no responder a este correo.</p>
                <p><?php echo date('d/m/Y H:i:s'); ?></p>
            </div>
        </div>
    </div>
</body>

</html>