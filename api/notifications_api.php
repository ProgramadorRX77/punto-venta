<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../controllers/NotificationController.php';
require_once __DIR__ . '/../config/session.php';

// Verificar autenticación
SessionManager::init();
if (!SessionManager::isAuthenticated()) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

$notificationController = new NotificationController();
$data = json_decode(file_get_contents('php://input'), true);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';

    switch ($action) {
        case 'get_unread':
            $result = $notificationController->getUnreadNotifications();
            echo json_encode($result);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
            break;
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$data || !isset($data['action'])) {
        echo json_encode(['success' => false, 'message' => 'Acción no especificada']);
        exit();
    }

    switch ($data['action']) {
        case 'mark_read':
            $result = $notificationController->markAsRead($data['id']);
            echo json_encode(['success' => $result]);
            break;

        case 'mark_all_read':
            $result = $notificationController->markAllAsRead();
            echo json_encode(['success' => $result]);
            break;

        case 'test_email':
            $mailer = new Mailer();
            $result = $mailer->send(ADMIN_EMAILS, 'Prueba de Correo', '<h1>Prueba</h1><p>Este es un correo de prueba del sistema de ferretería.</p>');
            echo json_encode($result);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
            break;
    }
}
