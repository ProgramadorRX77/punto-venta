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
            background: #3498db;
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

        .info-box {
            background: white;
            padding: 15px;
            border-radius: 5px;
            margin: 15px 0;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #eee;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .difference-positive {
            color: #27ae60;
            font-weight: bold;
        }

        .difference-negative {
            color: #e74c3c;
            font-weight: bold;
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
            <h1>💰 Cierre de Caja</h1>
        </div>
        <div class="content">
            <p>Se ha realizado el cierre de caja del día <?php echo date('d/m/Y'); ?>.</p>

            <div class="info-box">
                <div class="info-row">
                    <strong>Usuario:</strong>
                    <span><?php echo $cashData['user_name']; ?></span>
                </div>
                <div class="info-row">
                    <strong>Fecha de Apertura:</strong>
                    <span><?php echo date('d/m/Y H:i', strtotime($cashData['opening_date'])); ?></span>
                </div>
                <div class="info-row">
                    <strong>Monto Inicial:</strong>
                    <span>RD$ <?php echo number_format($cashData['opening_amount'], 2); ?></span>
                </div>
                <div class="info-row">
                    <strong>Ventas en Efectivo:</strong>
                    <span>RD$ <?php echo number_format($cashData['cash_sales'], 2); ?></span>
                </div>
                <div class="info-row">
                    <strong>Ventas con Tarjeta:</strong>
                    <span>RD$ <?php echo number_format($cashData['card_sales'], 2); ?></span>
                </div>
                <div class="info-row">
                    <strong>Transferencias:</strong>
                    <span>RD$ <?php echo number_format($cashData['transfer_sales'], 2); ?></span>
                </div>
                <div class="info-row">
                    <strong>Gastos:</strong>
                    <span>RD$ <?php echo number_format($cashData['expenses'], 2); ?></span>
                </div>
                <div class="info-row">
                    <strong>Efectivo Esperado:</strong>
                    <span>RD$ <?php echo number_format($cashData['expected_amount'], 2); ?></span>
                </div>
                <div class="info-row">
                    <strong>Efectivo Real:</strong>
                    <span>RD$ <?php echo number_format($cashData['closing_amount'], 2); ?></span>
                </div>
                <div class="info-row">
                    <strong>Diferencia:</strong>
                    <span class="<?php echo $cashData['difference'] >= 0 ? 'difference-positive' : 'difference-negative'; ?>">
                        RD$ <?php echo number_format($cashData['difference'], 2); ?>
                        (<?php echo $cashData['difference'] >= 0 ? 'Sobrante' : 'Faltante'; ?>)
                    </span>
                </div>
            </div>

            <?php if (!empty($cashData['notes'])): ?>
                <p><strong>Notas:</strong><br><?php echo nl2br(htmlspecialchars($cashData['notes'])); ?></p>
            <?php endif; ?>

            <div class="footer">
                <p>Este es un mensaje automático del Sistema de Ferretería.<br>
                    Por favor no responder a este correo.</p>
                <p><?php echo date('d/m/Y H:i:s'); ?></p>
            </div>
        </div>
    </div>
</body>

</html>