<?php

/**
 * Controlador de Ventas
 * Archivo: controllers/SaleController.php
 */
require_once __DIR__ . '/../models/CashRegister.php';
require_once __DIR__ . '/../models/Sale.php';
require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../config/session.php';

class SaleController
{
    private $sale;
    private $product;
    private $client;

    public function __construct()
    {
        $this->sale = new Sale();
        $this->product = new Product();
        $this->client = new Client();
        SessionManager::init();

        if (!SessionManager::isAuthenticated()) {
            header('Location: /practicas/punto-venta/views/login/index.php');
            exit();
        }
    }

    /**
     * Listar ventas para el administrador - MÉTODO INDEX
     */
    public function index()
    {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : null;
        $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : null;

        $sales = $this->sale->getAll($page, 15, $search, $startDate, $endDate);
        $total = $this->sale->getTotalCount($search, $startDate, $endDate);
        $summary = $this->sale->getSalesSummary($startDate, $endDate);
        $totalPages = ceil($total / 15);

        return [
            'sales' => $sales,
            'summary' => $summary,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
            'search' => $search,
            'startDate' => $startDate,
            'endDate' => $endDate
        ];
    }

    /**
     * Ver detalle de venta
     */
    public function view($id)
    {
        $sale = $this->sale->getById($id);

        if (!$sale) {
            header('Location: index.php?error=Venta no encontrada');
            exit();
        }

        return $sale;
    }

    /**
     * Anular venta
     */
    public function void($id, $reason)
    {
        $user_id = SessionManager::get('user_id');
        return $this->sale->void($id, $reason, $user_id);
    }

    /**
     * Exportar ventas a Excel (CSV)
     */
    public function export($startDate = null, $endDate = null)
    {
        $sales = $this->sale->getAll(1, 9999, '', $startDate, $endDate);

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=ventas_' . date('Y-m-d') . '.csv');

        $output = fopen('php://output', 'w');
        fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($output, [
            'Factura',
            'Fecha',
            'Vendedor',
            'Cliente',
            'RNC',
            'Subtotal (RD$)',
            'ITBIS (18%)',
            'Total (RD$)',
            'Método Pago',
            'Estado'
        ]);

        foreach ($sales as $sale) {
            fputcsv($output, [
                $sale['invoice_number'],
                date('d/m/Y H:i', strtotime($sale['created_at'])),
                $sale['user_name'],
                $sale['client_name'] ?? 'Consumidor Final',
                $sale['client_rnc'] ?? 'N/A',
                number_format($sale['subtotal'], 2),
                number_format($sale['tax'], 2),
                number_format($sale['total'], 2),
                $this->getPaymentMethodText($sale['payment_method']),
                $sale['is_void'] ? 'Anulada' : 'Válida'
            ]);
        }

        fclose($output);
        exit();
    }

    /**
     * Obtener texto del método de pago
     */
    private function getPaymentMethodText($method)
    {
        switch ($method) {
            case 'cash':
                return 'Efectivo';
            case 'card':
                return 'Tarjeta';
            case 'transfer':
                return 'Transferencia';
            default:
                return $method;
        }
    }

    /**
     * Obtener productos para el POS
     */
    public function getProductsForPOS()
    {
        try {
            $database = new Database();
            $conn = $database->getConnection();

            $query = "SELECT id, code, name, price, stock, image_url 
                  FROM products 
                  WHERE is_active = 1 AND stock > 0 
                  ORDER BY name ASC";

            $stmt = $conn->prepare($query);
            $stmt->execute();
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $result = [];
            foreach ($products as $product) {
                $imageUrl = null;
                if (!empty($product['image_url'])) {
                    $filePath = $_SERVER['DOCUMENT_ROOT'] . '/practicas/punto-venta/uploads/products/' . $product['image_url'];
                    if (file_exists($filePath)) {
                        $imageUrl = '/practicas/punto-venta/uploads/products/' . $product['image_url'];
                    }
                }

                $result[] = [
                    'id' => $product['id'],
                    'code' => $product['code'],
                    'name' => $product['name'],
                    'price' => floatval($product['price']),
                    'stock' => intval($product['stock']),
                    'image_url' => $imageUrl
                ];
            }

            return $result;
        } catch (Exception $e) {
            error_log("Error en getProductsForPOS: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Buscar productos
     */
    public function searchProducts($term)
    {
        try {
            $database = new Database();
            $conn = $database->getConnection();

            if (empty($term)) {
                $query = "SELECT id, code, name, price, stock, image_url 
                      FROM products 
                      WHERE is_active = 1 AND stock > 0 
                      ORDER BY name ASC";
                $stmt = $conn->prepare($query);
            } else {
                $query = "SELECT id, code, name, price, stock, image_url 
                      FROM products 
                      WHERE is_active = 1 AND stock > 0 
                      AND (name LIKE ? OR code LIKE ?)
                      ORDER BY name ASC";
                $stmt = $conn->prepare($query);
                $searchTerm = "%$term%";
                $stmt->bindParam(1, $searchTerm);
                $stmt->bindParam(2, $searchTerm);
            }

            $stmt->execute();
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

            $result = [];
            foreach ($products as $product) {
                $result[] = [
                    'id' => $product['id'],
                    'code' => $product['code'],
                    'name' => $product['name'],
                    'price' => floatval($product['price']),
                    'stock' => intval($product['stock']),
                    'image_url' => $product['image_url'] ? '/practicas/punto-venta/uploads/products/' . $product['image_url'] : null
                ];
            }

            return $result;
        } catch (Exception $e) {
            error_log("Error en searchProducts: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener producto por código
     */
    public function getProductByCode($code)
    {
        return $this->product->getByCode($code);
    }

    /**
     * Procesar venta - CON ACTUALIZACIÓN DE CAJA
     */
    public function processSale($data)
    {
        error_log("=== INICIANDO processSale ===");
        error_log("Datos recibidos: " . print_r($data, true));

        if (empty($data['items'])) {
            return ['success' => false, 'message' => 'No hay productos en el carrito'];
        }

        // Verificar stock
        foreach ($data['items'] as $item) {
            $product = $this->product->getById($item['product_id']);
            if (!$product) {
                return ['success' => false, 'message' => "Producto no encontrado"];
            }
            if ($product['stock'] < $item['quantity']) {
                return ['success' => false, 'message' => "Stock insuficiente para {$product['name']}"];
            }
        }

        // Calcular totales
        $subtotal = 0;
        foreach ($data['items'] as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        $tax = $subtotal * 0.18;
        $total = $subtotal + $tax;

        // Obtener user_id válido
        $user_id = SessionManager::get('user_id');
        if (!$user_id) {
            $query = "SELECT TOP 1 id FROM users WHERE role = 'admin'";
            $conn = (new Database())->getConnection();
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            $user_id = $user['id'];
        }

        $saleData = [
            'user_id' => $user_id,
            'client_id' => $data['client_id'] ?? null,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $total,
            'payment_method' => $data['payment_method'] ?? 'cash',
            'items' => $data['items']
        ];

        // Crear la venta
        $result = $this->sale->create($saleData);

        if ($result['success']) {
            // ===== ACTUALIZAR CAJA =====
            try {
                $cashRegister = new CashRegister();
                $openCashier = $cashRegister->getOpenCashier();

                if ($openCashier) {
                    $field = '';
                    switch ($saleData['payment_method']) {
                        case 'cash':
                            $field = 'cash_sales';
                            break;
                        case 'card':
                            $field = 'card_sales';
                            break;
                        case 'transfer':
                            $field = 'transfer_sales';
                            break;
                    }

                    if ($field) {
                        $conn = (new Database())->getConnection();
                        $updateQuery = "UPDATE cash_register SET $field = $field + :amount WHERE id = :id";
                        $updateStmt = $conn->prepare($updateQuery);
                        $updateStmt->bindParam(':amount', $total);
                        $updateStmt->bindParam(':id', $openCashier['id']);
                        $updateStmt->execute();
                        error_log("Caja actualizada: $field + $total para caja ID: " . $openCashier['id']);
                    }
                } else {
                    error_log("No hay caja abierta para actualizar");
                }
            } catch (Exception $e) {
                error_log("Error al actualizar caja: " . $e->getMessage());
            }

            $saleDetails = $this->sale->getById($result['sale_id']);

            return [
                'success' => true,
                'message' => 'Venta procesada exitosamente',
                'sale_id' => $result['sale_id'],
                'invoice_number' => $result['invoice_number'],
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'items' => $saleDetails['items']
            ];
        } else {
            error_log("Error en create: " . ($result['message'] ?? 'Error desconocido'));
            return $result;
        }
    }

    /**
     * Buscar clientes
     */
    public function searchClients($term)
    {
        try {
            $database = new Database();
            $conn = $database->getConnection();

            $query = "SELECT id, name, rnc, phone, email FROM clients";

            $stmt = $conn->prepare($query);
            $stmt->execute();
            $allClients = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($allClients)) {
                return [];
            }

            if (!empty($term)) {
                $filtered = [];
                $termLower = strtolower($term);
                foreach ($allClients as $client) {
                    if (
                        strpos(strtolower($client['name']), $termLower) !== false ||
                        strpos(strtolower($client['rnc'] ?? ''), $termLower) !== false ||
                        strpos(strtolower($client['phone'] ?? ''), $termLower) !== false
                    ) {
                        $filtered[] = $client;
                    }
                }
                return $filtered;
            }

            return $allClients;
        } catch (Exception $e) {
            error_log("Error en searchClients: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener venta por ID
     */
    public function getSale($id)
    {
        return $this->sale->getById($id);
    }
}
