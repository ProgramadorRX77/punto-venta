<?php
require_once __DIR__ . '/../../../controllers/NotificationController.php';

$notificationController = new NotificationController();
$notifications = $notificationController->getHistory($_GET['page'] ?? 1);

$page_title = 'Centro de Notificaciones';
$extra_js = 'admin/notifications.js';

include_once __DIR__ . '/../../../includes/header.php';
?>

<div class="admin-container">
    <?php include_once __DIR__ . '/../sidebar.php'; ?>

    <main class="main-content">
        <header class="content-header">
            <h1>Centro de Notificaciones</h1>
            <div class="header-actions">
                <a href="settings.php" class="btn-secondary">
                    <i class="fas fa-cog"></i> Configuración
                </a>
                <a href="logs.php" class="btn-secondary">
                    <i class="fas fa-history"></i> Historial
                </a>
            </div>
        </header>

        <div class="content-body">
            <!-- Notificaciones recientes -->
            <div class="notifications-list">
                <h2>Notificaciones Recientes</h2>

                <?php foreach ($notifications['notifications'] as $notification): ?>
                    <div class="notification-item <?php echo $notification['is_read'] ? 'read' : 'unread'; ?>"
                        data-id="<?php echo $notification['id']; ?>">
                        <div class="notification-icon">
                            <?php
                            $icon = '';
                            switch ($notification['type']) {
                                case 'low_stock':
                                    $icon = 'fa-exclamation-triangle';
                                    $color = '#e74c3c';
                                    break;
                                case 'cash_closed':
                                    $icon = 'fa-money-bill-wave';
                                    $color = '#27ae60';
                                    break;
                                case 'backup':
                                    $icon = 'fa-database';
                                    $color = '#3498db';
                                    break;
                                case 'important_sale':
                                    $icon = 'fa-chart-line';
                                    $color = '#f39c12';
                                    break;
                                default:
                                    $icon = 'fa-bell';
                                    $color = '#7f8c8d';
                            }
                            ?>
                            <i class="fas <?php echo $icon; ?>" style="color: <?php echo $color; ?>;"></i>
                        </div>
                        <div class="notification-content">
                            <div class="notification-title">
                                <strong><?php echo htmlspecialchars($notification['title']); ?></strong>
                                <?php if (!$notification['is_read']): ?>
                                    <span class="badge">Nueva</span>
                                <?php endif; ?>
                            </div>
                            <div class="notification-message">
                                <?php echo nl2br(htmlspecialchars($notification['message'])); ?>
                            </div>
                            <div class="notification-date">
                                <i class="fas fa-clock"></i>
                                <?php echo date('d/m/Y H:i:s', strtotime($notification['created_at'])); ?>
                            </div>
                        </div>
                        <div class="notification-actions">
                            <?php if (!$notification['is_read']): ?>
                                <button onclick="markAsRead(<?php echo $notification['id']; ?>)"
                                    class="btn-mark-read" title="Marcar como leída">
                                    <i class="fas fa-check"></i>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <?php if (empty($notifications['notifications'])): ?>
                    <div class="empty-state">
                        <i class="fas fa-bell-slash"></i>
                        <p>No hay notificaciones</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </main>
</div>

<style>
    .notifications-list {
        background: white;
        border-radius: 10px;
        overflow: hidden;
    }

    .notifications-list h2 {
        padding: 20px;
        margin: 0;
        border-bottom: 1px solid #e9ecef;
        color: #2c3e50;
    }

    .notification-item {
        display: flex;
        padding: 20px;
        border-bottom: 1px solid #e9ecef;
        transition: background 0.3s;
    }

    .notification-item.unread {
        background: #f8f9fa;
        border-left: 4px solid #3498db;
    }

    .notification-item:hover {
        background: #f8f9fa;
    }

    .notification-icon {
        width: 50px;
        text-align: center;
    }

    .notification-icon i {
        font-size: 24px;
    }

    .notification-content {
        flex: 1;
        padding: 0 15px;
    }

    .notification-title {
        margin-bottom: 8px;
    }

    .badge {
        background: #3498db;
        color: white;
        padding: 2px 8px;
        border-radius: 3px;
        font-size: 11px;
        margin-left: 8px;
    }

    .notification-message {
        color: #555;
        margin-bottom: 8px;
        line-height: 1.5;
    }

    .notification-date {
        font-size: 12px;
        color: #7f8c8d;
    }

    .notification-actions {
        display: flex;
        align-items: center;
    }

    .btn-mark-read {
        background: none;
        border: none;
        cursor: pointer;
        color: #27ae60;
        font-size: 16px;
        padding: 5px;
        transition: transform 0.3s;
    }

    .btn-mark-read:hover {
        transform: scale(1.1);
    }

    .empty-state {
        text-align: center;
        padding: 60px 20px;
        color: #7f8c8d;
    }

    .empty-state i {
        font-size: 48px;
        margin-bottom: 15px;
    }
</style>

<script>
    function markAsRead(id) {
        $.ajax({
            url: '../../../api/notifications_api.php',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                action: 'mark_read',
                id: id
            }),
            success: function(response) {
                if (response.success) {
                    const item = $('.notification-item[data-id="' + id + '"]');
                    item.removeClass('unread');
                    item.find('.badge').remove();
                    item.find('.btn-mark-read').remove();
                }
            }
        });
    }
</script>

<?php include_once __DIR__ . '/../../../includes/footer.php'; ?>