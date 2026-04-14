<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../controllers/ProductController.php';
require_once __DIR__ . '/../config/session.php';

// Verificar autenticación
SessionManager::init();
if (!SessionManager::isAuthenticated()) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

$productController = new ProductController();
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['action'])) {
    echo json_encode(['success' => false, 'message' => 'Acción no especificada']);
    exit();
}

switch ($data['action']) {
    case 'update_stock':
        if (!isset($data['id']) || !isset($data['quantity'])) {
            echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
            exit();
        }
        $result = $productController->updateStock($data['id'], $data['quantity'], $data['reason'] ?? '');
        echo json_encode($result);
        break;

    case 'delete':
        if (!isset($data['id'])) {
            echo json_encode(['success' => false, 'message' => 'ID no especificado']);
            exit();
        }
        $result = $productController->delete($data['id']);
        echo json_encode($result);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
        break;
}
