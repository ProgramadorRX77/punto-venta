<?php
error_reporting(E_ALL);
ini_set('display_errors', 0);
header('Content-Type: application/json');

require_once __DIR__ . '/../controllers/SaleController.php';
require_once __DIR__ . '/../config/session.php';

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Función para enviar respuesta JSON
function sendJson($data)
{
    echo json_encode($data);
    exit();
}

// Verificar autenticación
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    sendJson(['success' => false, 'message' => 'No autorizado']);
}

$saleController = new SaleController();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $action = $_GET['action'] ?? '';

    switch ($action) {
        case 'get_products':
            try {
                $products = $saleController->getProductsForPOS();
                sendJson($products);
            } catch (Exception $e) {
                sendJson(['error' => $e->getMessage()]);
            }
            break;

        case 'search_products':
            try {
                $term = $_GET['term'] ?? '';
                $products = $saleController->searchProducts($term);
                sendJson($products);
            } catch (Exception $e) {
                sendJson([]);
            }
            break;

        case 'get_product_by_code':
            try {
                $code = $_GET['code'] ?? '';
                $product = $saleController->getProductByCode($code);
                sendJson($product);
            } catch (Exception $e) {
                sendJson(null);
            }
            break;

        case 'search_clients':
            try {
                $term = $_GET['term'] ?? '';
                $clients = $saleController->searchClients($term);
                sendJson($clients);
            } catch (Exception $e) {
                sendJson([]);
            }
            break;

        default:
            sendJson(['error' => 'Acción no válida']);
            break;
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (!$data || !isset($data['action'])) {
        sendJson(['success' => false, 'message' => 'Acción no especificada']);
    }

    switch ($data['action']) {
        case 'process_sale':
            try {
                $result = $saleController->processSale($data['data']);
                sendJson($result);
            } catch (Exception $e) {
                sendJson(['success' => false, 'message' => $e->getMessage()]);
            }
            break;

        default:
            sendJson(['success' => false, 'message' => 'Acción no válida']);
            break;
    }
} else {
    sendJson(['success' => false, 'message' => 'Método no permitido']);
}
