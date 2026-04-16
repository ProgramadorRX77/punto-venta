<?php
require_once __DIR__ . '/../../../config/session.php';

// Solo administradores pueden acceder
if (!SessionManager::isAdmin()) {
    header('Location: /practicas/punto-venta/views/login/index.php');
    exit();
}

$page_title = 'Configuración de Notificaciones';

include_once __DIR__ . '/../../../includes/header.php';
?>

<div class="admin-container">
    <?php include_once __DIR__ . '/../sidebar.php'; ?>

    <main class="main-content">
        <header class="content-header">
            <h1>Configuración de Notificaciones</h1>
        </header>

        <div class="content-body">
            <form id="settingsForm" class="settings-form">
                <div class="settings-section">
                    <h3>Configuración SMTP</h3>
                    <div class="form-group">
                        <label>Servidor SMTP:</label>
                        <input type="text" id="smtp_host" value="<?php echo SMTP_HOST; ?>" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Puerto:</label>
                        <input type="number" id="smtp_port" value="<?php echo SMTP_PORT; ?>" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Usuario:</label>
                        <input type="text" id="smtp_user" value="<?php echo SMTP_USER; ?>" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Contraseña:</label>
                        <input type="password" id="smtp_pass" value="<?php echo str_repeat('*', strlen(SMTP_PASS)); ?>"
                            class="form-control">
                        <small>Dejar en blanco para mantener la contraseña actual</small>
                    </div>
                </div>

                <div class="settings-section">
                    <h3>Alertas de Stock</h3>
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" id="notify_low_stock"
                                <?php echo NOTIFY_LOW_STOCK ? 'checked' : ''; ?>>
                            <span>Notificar cuando el stock sea bajo</span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Umbral de stock bajo:</label>
                        <input type="number" id="low_stock_threshold" value="<?php echo LOW_STOCK_THRESHOLD; ?>"
                            class="form-control">
                        <small>Número mínimo de unidades para considerar stock bajo</small>
                    </div>
                </div>

                <div class="settings-section">
                    <h3>Reportes Diarios</h3>
                    <div class="form-group">
                        <label class="checkbox-label">
                            <input type="checkbox" id="notify_daily_report"
                                <?php echo NOTIFY_DAILY_REPORT ? 'checked' : ''; ?>>
                            <span>Enviar reporte diario por email</span>
                        </label>
                    </div>
                    <div class="form-group">
                        <label>Hora de envío:</label>
                        <input type="time" id="daily_report_time" value="<?php echo DAILY_REPORT_TIME; ?>"
                            class="form-control">
                    </div>
                </div>

                <div class="settings-section">
                    <h3>Alertas de Ventas</h3>
                    <div class="form-group">
                        <label>Notificar ventas mayores a (RD$):</label>
                        <input type="number" id="notify_sales_amount" value="<?php echo NOTIFY_SALES_AMOUNT; ?>"
                            class="form-control">
                    </div>
                </div>

                <div class="settings-section">
                    <h3>Administradores</h3>
                    <div class="form-group">
                        <label>Emails de administradores:</label>
                        <textarea id="admin_emails" rows="4"
                            class="form-control"><?php echo implode("\n", ADMIN_EMAILS); ?></textarea>
                        <small>Un email por línea</small>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="button" onclick="testEmail()" class="btn-secondary">
                        <i class="fas fa-envelope"></i> Probar Envío
                    </button>
                    <button type="button" onclick="saveSettings()" class="btn-primary">
                        <i class="fas fa-save"></i> Guardar Configuración
                    </button>
                </div>
            </form>
        </div>
    </main>
</div>

<style>
    .settings-form {
        max-width: 600px;
    }

    .settings-section {
        background: white;
        border-radius: 10px;
        padding: 20px;
        margin-bottom: 20px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .settings-section h3 {
        margin-bottom: 20px;
        color: #2c3e50;
        border-bottom: 2px solid #3498db;
        padding-bottom: 10px;
    }

    .form-group {
        margin-bottom: 15px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
        color: #555;
    }

    .form-control {
        width: 100%;
        padding: 8px 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 14px;
    }

    .checkbox-label {
        display: flex;
        align-items: center;
        gap: 10px;
        cursor: pointer;
    }

    .checkbox-label input {
        width: auto;
    }

    .form-actions {
        display: flex;
        gap: 10px;
        justify-content: flex-end;
        margin-top: 20px;
    }

    .btn-primary,
    .btn-secondary {
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        font-size: 14px;
    }

    .btn-primary {
        background: #27ae60;
        color: white;
    }

    .btn-secondary {
        background: #95a5a6;
        color: white;
    }
</style>

<script>
    function saveSettings() {
        const settings = {
            smtp_host: $('#smtp_host').val(),
            smtp_port: $('#smtp_port').val(),
            smtp_user: $('#smtp_user').val(),
            smtp_pass: $('#smtp_pass').val(),
            notify_low_stock: $('#notify_low_stock').is(':checked'),
            low_stock_threshold: $('#low_stock_threshold').val(),
            notify_daily_report: $('#notify_daily_report').is(':checked'),
            daily_report_time: $('#daily_report_time').val(),
            notify_sales_amount: $('#notify_sales_amount').val(),
            admin_emails: $('#admin_emails').val().split('\n').filter(e => e.trim())
        };

        $.ajax({
            url: '../../../api/notifications_api.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                action: 'save_settings',
                settings: settings
            }),
            success: function(response) {
                if (response.success) {
                    alert('Configuración guardada exitosamente');
                } else {
                    alert('Error: ' + response.message);
                }
            }
        });
    }

    function testEmail() {
        $.ajax({
            url: '../../../api/notifications_api.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                action: 'test_email'
            }),
            success: function(response) {
                if (response.success) {
                    alert('Email de prueba enviado exitosamente');
                } else {
                    alert('Error: ' + response.message);
                }
            }
        });
    }
</script>

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>