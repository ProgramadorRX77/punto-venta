<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../config/session.php');

// Verificar autenticación
SessionManager::init();
if (!SessionManager::isAuthenticated()) {
    echo json_encode(['success' => false, 'message' => 'No autorizado']);
    exit();
}

$client = new Client();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (!$data) {
        echo json_encode(['success' => false, 'message' => 'Datos no válidos']);
        exit();
    }
    
    // Validar datos
    $errors = $client->validate($data);
    
    if (!empty($errors)) {
        echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
        exit();
    }
    
    // Crear cliente
    $id = $client->create($data);
    
    if ($id) {
        $newClient = $client->getById($id);
        echo json_encode([
            'success' => true,
            'client' => $newClient,
            'message' => 'Cliente creado exitosamente'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error al crear el cliente']);
    }
    exit();
}

// Si no es POST
echo json_encode(['success' => false, 'message' => 'Método no permitido']);
?>