<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../controllers/SaleController.php';
require_once __DIR__ . '/../config/session.php';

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
        case 'get_products':
            $products = $saleController->getProductsForPOS();
            echo json_encode($products);
            break;

        case 'search_products':
            $term = $_GET['term'] ?? '';
            $products = $saleController->searchProducts($term);
            echo json_encode($products);
            break;

        case 'get_product_by_code':
            $code = $_GET['code'] ?? '';
            $product = $saleController->getProductByCode($code);
            echo json_encode($product);
            break;

        case 'search_clients':
            $term = $_GET['term'] ?? '';
            $clients = $saleController->searchClients($term);
            echo json_encode($clients);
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
        case 'process_sale':
            $result = $saleController->processSale($data['data']);
            echo json_encode($result);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
            break;
    }
}
