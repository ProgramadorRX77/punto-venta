<?php

/**
 * Modelo de Venta
 * Archivo: models/Sale.php
 */

require_once __DIR__ . '/../config/database.php';

class Sale
{
    private $conn;
    private $table = 'sales';
    private $details_table = 'sale_details';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Obtener todas las ventas - CON TODOS LOS FILTROS
     */
    public function getAll($page = 1, $limit = 15, $search = '', $startDate = null, $endDate = null)
    {
        $offset = ($page - 1) * $limit;

        // Consulta base
        $query = "SELECT s.*, 
                  u.full_name as user_name, 
                  c.name as client_name,
                  c.rnc as client_rnc
                  FROM " . $this->table . " s
                  LEFT JOIN users u ON s.user_id = u.id
                  LEFT JOIN clients c ON s.client_id = c.id
                  WHERE 1=1";

        // Agregar filtros
        if (!empty($search)) {
            $query .= " AND (c.name LIKE '%$search%' 
                       OR c.rnc LIKE '%$search%' 
                       OR s.invoice_number LIKE '%$search%'
                       OR u.full_name LIKE '%$search%')";
        }

        if ($startDate && $endDate) {
            $query .= " AND CAST(s.created_at AS DATE) BETWEEN '$startDate' AND '$endDate'";
        }

        $query .= " ORDER BY s.created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $allSales = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Paginación manual en PHP
        return array_slice($allSales, $offset, $limit);
    }

    /**
     * Contar total de ventas - CON TODOS LOS FILTROS
     */
    public function getTotalCount($search = '', $startDate = null, $endDate = null)
    {
        $query = "SELECT COUNT(*) as total FROM " . $this->table . " s
                  LEFT JOIN users u ON s.user_id = u.id
                  LEFT JOIN clients c ON s.client_id = c.id
                  WHERE 1=1";

        if (!empty($search)) {
            $query .= " AND (c.name LIKE '%$search%' 
                       OR c.rnc LIKE '%$search%' 
                       OR s.invoice_number LIKE '%$search%'
                       OR u.full_name LIKE '%$search%')";
        }

        if ($startDate && $endDate) {
            $query .= " AND CAST(s.created_at AS DATE) BETWEEN '$startDate' AND '$endDate'";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    /**
     * Obtener resumen de ventas por período
     */
    public function getSalesSummary($startDate = null, $endDate = null)
    {
        $query = "SELECT 
                    COUNT(*) as total_sales,
                    ISNULL(SUM(total), 0) as total_amount,
                    ISNULL(AVG(total), 0) as average_ticket,
                    SUM(CASE WHEN client_id IS NOT NULL THEN 1 ELSE 0 END) as sales_with_client
                  FROM " . $this->table . "
                  WHERE is_void = 0";

        if ($startDate && $endDate) {
            $query .= " AND CAST(created_at AS DATE) BETWEEN '$startDate' AND '$endDate'";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener ventas del día
     */
    public function getTodaySales()
    {
        $query = "SELECT COUNT(*) as total, ISNULL(SUM(total), 0) as amount 
                  FROM " . $this->table . " 
                  WHERE CAST(created_at AS DATE) = CAST(GETDATE() AS DATE) 
                  AND is_void = 0";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener ventas del mes
     */
    public function getMonthSales()
    {
        $query = "SELECT COUNT(*) as total, ISNULL(SUM(total), 0) as amount 
                  FROM " . $this->table . " 
                  WHERE MONTH(created_at) = MONTH(GETDATE()) 
                  AND YEAR(created_at) = YEAR(GETDATE())
                  AND is_void = 0";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener venta por ID con detalles
     */
    public function getById($id)
    {
        $query = "SELECT s.*, u.full_name as user_name, c.name as client_name, c.rnc, c.phone, c.email
                  FROM " . $this->table . " s
                  LEFT JOIN users u ON s.user_id = u.id
                  LEFT JOIN clients c ON s.client_id = c.id
                  WHERE s.id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        $sale = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($sale) {
            $query = "SELECT sd.*, p.name as product_name, p.code as product_code
                      FROM " . $this->details_table . " sd
                      LEFT JOIN products p ON sd.product_id = p.id
                      WHERE sd.sale_id = :sale_id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':sale_id', $id);
            $stmt->execute();
            $sale['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        return $sale;
    }

    /**
     * Crear nueva venta - CON VERIFICACIÓN DE USER_ID
     */

    public function create($data)
    {
        $this->conn->beginTransaction();

        try {
            // Verificar que el user_id existe
            $userId = $data['user_id'];
            $checkUser = "SELECT id FROM users WHERE id = :id";
            $checkStmt = $this->conn->prepare($checkUser);
            $checkStmt->bindParam(':id', $userId);
            $checkStmt->execute();

            if (!$checkStmt->fetch()) {
                // Obtener un usuario administrador
                $getAdmin = "SELECT TOP 1 id FROM users WHERE role = 'admin'";
                $adminStmt = $this->conn->prepare($getAdmin);
                $adminStmt->execute();
                $admin = $adminStmt->fetch(PDO::FETCH_ASSOC);
                $userId = $admin['id'];
            }

            // Generar número de factura
            $year = date('Y');
            $month = date('m');
            $countQuery = "SELECT COUNT(*) as total FROM " . $this->table;
            $countStmt = $this->conn->prepare($countQuery);
            $countStmt->execute();
            $count = $countStmt->fetch(PDO::FETCH_ASSOC);
            $number = str_pad($count['total'] + 1, 6, '0', STR_PAD_LEFT);
            $invoiceNumber = "FAC-{$year}{$month}-{$number}";

            // Insertar venta
            $query = "INSERT INTO " . $this->table . " 
                  (invoice_number, user_id, client_id, total, subtotal, tax, payment_method) 
                  VALUES 
                  (:invoice_number, :user_id, :client_id, :total, :subtotal, :tax, :payment_method)";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':invoice_number', $invoiceNumber);
            $stmt->bindParam(':user_id', $userId);
            $stmt->bindParam(':client_id', $data['client_id']);
            $stmt->bindParam(':total', $data['total']);
            $stmt->bindParam(':subtotal', $data['subtotal']);
            $stmt->bindParam(':tax', $data['tax']);
            $stmt->bindParam(':payment_method', $data['payment_method']);
            $stmt->execute();

            $saleId = $this->conn->lastInsertId();

            // Insertar detalles y actualizar stock
            foreach ($data['items'] as $item) {
                $detailQuery = "INSERT INTO " . $this->details_table . " 
                            (sale_id, product_id, quantity, price, subtotal) 
                            VALUES 
                            (:sale_id, :product_id, :quantity, :price, :subtotal)";

                $detailStmt = $this->conn->prepare($detailQuery);
                $detailStmt->bindParam(':sale_id', $saleId);
                $detailStmt->bindParam(':product_id', $item['product_id']);
                $detailStmt->bindParam(':quantity', $item['quantity']);
                $detailStmt->bindParam(':price', $item['price']);
                $detailStmt->bindParam(':subtotal', $item['subtotal']);
                $detailStmt->execute();

                // Actualizar stock
                $stockQuery = "UPDATE products SET stock = stock - :quantity WHERE id = :id";
                $stockStmt = $this->conn->prepare($stockQuery);
                $stockStmt->bindParam(':quantity', $item['quantity']);
                $stockStmt->bindParam(':id', $item['product_id']);
                $stockStmt->execute();
            }

            $this->conn->commit();

            // Actualizar caja
            $this->updateCashRegister($saleId, $data['payment_method'], $data['total']);

            return [
                'success' => true,
                'sale_id' => $saleId,
                'invoice_number' => $invoiceNumber
            ];
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Error al crear venta: " . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Error al procesar la venta: ' . $e->getMessage()
            ];
        }
    }

    private function updateCashRegister($saleId, $paymentMethod, $amount)
    {
        try {
            $query = "SELECT id FROM cash_register WHERE status = 'open' AND CAST(opening_date AS DATE) = CAST(GETDATE() AS DATE)";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $cashier = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($cashier) {
                $field = '';
                switch ($paymentMethod) {
                    case 'cash':
                        $field = 'cash_sales';
                        break;
                    case 'card':
                        $field = 'card_sales';
                        break;
                    case 'transfer':
                        $field = 'transfer_sales';
                        break;
                    default:
                        return;
                }

                $update = "UPDATE cash_register SET $field = $field + :amount WHERE id = :id";
                $updateStmt = $this->conn->prepare($update);
                $updateStmt->bindParam(':amount', $amount);
                $updateStmt->bindParam(':id', $cashier['id']);
                $updateStmt->execute();
                error_log("Caja actualizada: $field + $amount");
            }
        } catch (Exception $e) {
            error_log("Error al actualizar caja: " . $e->getMessage());
        }
    }

    /**
     * Generar número de factura
     */
    private function generateInvoiceNumber()
    {
        $year = date('Y');
        $month = date('m');

        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        $number = str_pad($result['total'] + 1, 6, '0', STR_PAD_LEFT);
        return "FAC-{$year}{$month}-{$number}";
    }

    /**
     * Anular venta
     */
    public function void($id, $reason, $user_id)
    {
        $this->conn->beginTransaction();

        try {
            // Obtener venta
            $query = "SELECT * FROM " . $this->table . " WHERE id = :id AND is_void = 0";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $sale = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$sale) {
                throw new Exception("Venta no encontrada o ya anulada");
            }

            // Anular venta
            $query = "UPDATE " . $this->table . " 
                      SET is_void = 1, void_reason = :reason 
                      WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':reason', $reason);
            $stmt->bindParam(':id', $id);
            $stmt->execute();

            // Restaurar stock
            $query = "SELECT * FROM " . $this->details_table . " WHERE sale_id = :sale_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':sale_id', $id);
            $stmt->execute();
            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($items as $item) {
                $query = "UPDATE products SET stock = stock + :quantity WHERE id = :id";
                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':quantity', $item['quantity']);
                $stmt->bindParam(':id', $item['product_id']);
                $stmt->execute();
            }

            $this->conn->commit();
            return [
                'success' => true,
                'message' => 'Venta anulada exitosamente'
            ];
        } catch (Exception $e) {
            $this->conn->rollBack();
            error_log("Error al anular venta: " . $e->getMessage());
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
}
