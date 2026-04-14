<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../controllers/ProviderController.php';
require_once __DIR__ . '/../config/session.php';

// Verificar autenticación
SessionManager::init();
if (!SessionManager::isAuthenticated()) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

$providerController = new ProviderController();
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['action'])) {
    echo json_encode(['success' => false, 'message' => 'Acción no especificada']);
    exit();
}

switch ($data['action']) {
    case 'delete':
        if (!isset($data['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID no especificado']);
            exit();
        }
        $result = $providerController->delete($data['id']);
        echo json_encode($result);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
        break;
}
