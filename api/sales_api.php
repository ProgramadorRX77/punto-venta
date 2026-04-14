<?php
header('Content-Type: application/json');

require_once __DIR__ . '/../controllers/SaleController.php';
require_once __DIR__ . '/../config/session.php');

// Verificar autenticación
SessionManager::init();
if (!SessionManager::isAuthenticated()) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

$saleController = new SaleController();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';
    
    switch ($action) {
        case 'get_sale':
            $id = $_GET['id'] ?? 0;
            $sale = $saleController->view($id);
            echo json_encode($sale);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
            break;
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data || !isset($data['action'])) {
        echo json_encode(['success' => false, 'message' => 'Acción no especificada']);
        exit();
    }
    
    switch ($data['action']) {
        case 'void':
            $result = $saleController->void($data['id'], $data['reason']);
            echo json_encode($result);
            break;
            
        default:
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
            break;
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['export'])) {
    $startDate = $_GET['start_date'] ?? null;
    $endDate = $_GET['end_date'] ?? null;
    $saleController->export($startDate, $endDate);
}
?>