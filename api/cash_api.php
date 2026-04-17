<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once __DIR__ . '/../controllers/CashController.php';
require_once __DIR__ . '/../config/session.php';

// Iniciar sesión
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Verificar autenticación
if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

$cashController = new CashController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);

    if (!$data || !isset($data['action'])) {
        echo json_encode(['success' => false, 'message' => 'Acción no especificada']);
        exit();
    }

    switch ($data['action']) {
        case 'open':
            $amount = isset($data['amount']) ? floatval($data['amount']) : 0;
            $notes = isset($data['notes']) ? $data['notes'] : '';

            if ($amount <= 0) {
                echo json_encode(['success' => false, 'message' => 'El monto inicial debe ser mayor a 0']);
                exit();
            }

            $result = $cashController->openCashier($amount, $notes);
            echo json_encode($result);
            break;

        case 'expense':
            $amount = isset($data['amount']) ? floatval($data['amount']) : 0;
            $description = isset($data['description']) ? $data['description'] : '';

            if ($amount <= 0) {
                echo json_encode(['success' => false, 'message' => 'El monto debe ser mayor a 0']);
                exit();
            }

            $result = $cashController->addExpense($amount, $description);
            echo json_encode($result);
            break;

        case 'close':
            $amount = isset($data['amount']) ? floatval($data['amount']) : 0;
            $notes = isset($data['notes']) ? $data['notes'] : '';

            if ($amount < 0) {
                echo json_encode(['success' => false, 'message' => 'El monto no puede ser negativo']);
                exit();
            }

            $result = $cashController->closeCashier($amount, $notes);
            echo json_encode($result);
            break;

        default:
            echo json_encode(['success' => false, 'message' => 'Acción no válida']);
            break;
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
}
