<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../controllers/CashController.php';
require_once __DIR__ . '/../config/session.php';

// Verificar autenticación
SessionManager::init();
if (!SessionManager::isAuthenticated()) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

$cashController = new CashController();
$data = json_decode(file_get_contents('php://input'), true);

if (!$data || !isset($data['action'])) {
    echo json_encode(['success' => false, 'message' => 'Acción no especificada']);
    exit();
}

switch ($data['action']) {
    case 'open':
        $result = $cashController->openCashier($data['amount'], $data['notes'] ?? '');
        echo json_encode($result);
        break;

    case 'expense':
        $result = $cashController->addExpense($data['amount'], $data['description']);
        echo json_encode($result);
        break;

    case 'close':
        $result = $cashController->closeCashier($data['amount'], $data['notes'] ?? '');
        echo json_encode($result);
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Acción no válida']);
        break;
}
