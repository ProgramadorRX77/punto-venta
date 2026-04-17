<?php

/**
 * Modelo de Caja Registradora
 * Archivo: models/CashRegister.php
 */

require_once __DIR__ . '/../config/database.php';

class CashRegister
{
    private $conn;
    private $table = 'cash_register';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->createTable();
    }

    /**
     * Crear tabla de caja si no existe
     */
    private function createTable()
    {
        $query = "IF NOT EXISTS (SELECT * FROM sysobjects WHERE name='cash_register' AND xtype='U')
                  CREATE TABLE cash_register (
                      id INT PRIMARY KEY IDENTITY(1,1),
                      user_id INT NOT NULL,
                      opening_amount DECIMAL(10,2) NOT NULL,
                      opening_date DATETIME DEFAULT GETDATE(),
                      closing_amount DECIMAL(10,2),
                      closing_date DATETIME,
                      expected_amount DECIMAL(10,2),
                      cash_sales DECIMAL(10,2) DEFAULT 0,
                      card_sales DECIMAL(10,2) DEFAULT 0,
                      transfer_sales DECIMAL(10,2) DEFAULT 0,
                      expenses DECIMAL(10,2) DEFAULT 0,
                      notes TEXT,
                      status VARCHAR(20) DEFAULT 'open',
                      closed_by INT,
                      FOREIGN KEY (user_id) REFERENCES users(id),
                      FOREIGN KEY (closed_by) REFERENCES users(id)
                  )";

        $this->conn->exec($query);
    }

    /**
     * Abrir caja - CON VERIFICACIÓN DE USER_ID
     */
    public function open($userId, $openingAmount, $notes = '')
    {
        // Verificar que el usuario existe
        $checkUser = "SELECT id FROM users WHERE id = :id";
        $checkStmt = $this->conn->prepare($checkUser);
        $checkStmt->bindParam(':id', $userId);
        $checkStmt->execute();

        if (!$checkStmt->fetch()) {
            // Buscar un usuario administrador
            $getAdmin = "SELECT TOP 1 id FROM users WHERE role = 'admin'";
            $adminStmt = $this->conn->prepare($getAdmin);
            $adminStmt->execute();
            $admin = $adminStmt->fetch(PDO::FETCH_ASSOC);

            if ($admin) {
                $userId = $admin['id'];
            } else {
                return ['success' => false, 'message' => 'No hay usuarios válidos en el sistema'];
            }
        }

        // Verificar si ya hay una caja abierta
        if ($this->hasOpenCashier()) {
            return ['success' => false, 'message' => 'Ya hay una caja abierta'];
        }

        try {
            $query = "INSERT INTO " . $this->table . " 
                  (user_id, opening_amount, notes, status) 
                  VALUES 
                  (:user_id, :opening_amount, :notes, 'open')";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':user_id', $userId);
            $stmt->bindParam(':opening_amount', $openingAmount);
            $stmt->bindParam(':notes', $notes);

            if ($stmt->execute()) {
                return [
                    'success' => true,
                    'message' => 'Caja abierta exitosamente',
                    'id' => $this->conn->lastInsertId()
                ];
            } else {
                $error = $stmt->errorInfo();
                return ['success' => false, 'message' => 'Error al abrir la caja: ' . $error[2]];
            }
        } catch (PDOException $e) {
            error_log("Error al abrir caja: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error al abrir la caja: ' . $e->getMessage()];
        }
    }

    /**
     * Verificar si hay caja abierta
     */
    public function hasOpenCashier()
    {
        $query = "SELECT id FROM " . $this->table . " 
                  WHERE status = 'open' 
                  AND CAST(opening_date AS DATE) = CAST(GETDATE() AS DATE)";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }

    /**
     * Obtener caja abierta actual
     */
    public function getOpenCashier()
    {
        $query = "SELECT cr.*, u.full_name as user_name 
                  FROM " . $this->table . " cr
                  INNER JOIN users u ON cr.user_id = u.id
                  WHERE cr.status = 'open' 
                  AND CAST(cr.opening_date AS DATE) = CAST(GETDATE() AS DATE)";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Actualizar ventas de caja - CORREGIDO
     */
    public function updateSales($saleId, $paymentMethod, $amount)
    {
        $cashier = $this->getOpenCashier();
        if (!$cashier) return false;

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
                return false;
        }

        $query = "UPDATE " . $this->table . " 
                  SET $field = $field + :amount 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':id', $cashier['id']);

        return $stmt->execute();
    }

    /**
     * Registrar gasto
     */
    public function addExpense($cashierId, $amount, $description, $userId)
    {
        $query = "UPDATE " . $this->table . " 
                  SET expenses = expenses + :amount,
                      notes = CONCAT(notes, CHAR(13) + CHAR(10), 'Gasto: ', :description, ' - RD$ ', :amount, ' (', GETDATE(), ')')
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':description', $description);
        $stmt->bindParam(':id', $cashierId);

        return $stmt->execute();
    }

    /* Cerrar caja - CORREGIDO
     */
    public function close($cashierId, $closingAmount, $notes = '', $userId)
    {
        try {
            $cashier = $this->getById($cashierId);
            if (!$cashier) {
                return ['success' => false, 'message' => 'Caja no encontrada'];
            }

            // Calcular monto esperado
            $expectedAmount = $cashier['opening_amount'] +
                $cashier['cash_sales'] -
                $cashier['expenses'];

            $difference = $closingAmount - $expectedAmount;

            $query = "UPDATE " . $this->table . " 
                  SET closing_amount = :closing_amount,
                      expected_amount = :expected_amount,
                      closing_date = GETDATE(),
                      notes = CONCAT(notes, CHAR(13) + CHAR(10), 'CIERRE: ', :notes, ' - Diferencia: RD$ ', :difference),
                      status = 'closed',
                      closed_by = :closed_by
                  WHERE id = :id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':closing_amount', $closingAmount);
            $stmt->bindParam(':expected_amount', $expectedAmount);
            $stmt->bindParam(':notes', $notes);
            $stmt->bindParam(':difference', $difference);
            $stmt->bindParam(':closed_by', $userId);
            $stmt->bindParam(':id', $cashierId);

            if ($stmt->execute()) {
                return [
                    'success' => true,
                    'message' => 'Caja cerrada exitosamente',
                    'expected' => $expectedAmount,
                    'difference' => $difference
                ];
            } else {
                $error = $stmt->errorInfo();
                return ['success' => false, 'message' => 'Error al cerrar la caja: ' . $error[2]];
            }
        } catch (PDOException $e) {
            error_log("Error al cerrar caja: " . $e->getMessage());
            return ['success' => false, 'message' => 'Error al cerrar la caja: ' . $e->getMessage()];
        }
    }

    /**
     * Obtener caja por ID
     */
    public function getById($id)
    {
        $query = "SELECT cr.*, u.full_name as user_name
                  FROM " . $this->table . " cr
                  INNER JOIN users u ON cr.user_id = u.id
                  WHERE cr.id = :id";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener historial de cajas
     */
    public function getHistory($limit = 30, $offset = 0)
    {
        $query = "SELECT cr.*, 
                  u1.full_name as user_name,
                  u2.full_name as closed_by_name
                  FROM " . $this->table . " cr
                  LEFT JOIN users u1 ON cr.user_id = u1.id
                  LEFT JOIN users u2 ON cr.closed_by = u2.id
                  ORDER BY cr.opening_date DESC
                  OFFSET :offset ROWS FETCH NEXT :limit ROWS ONLY";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener total de registros
     */
    public function getTotalCount()
    {
        $query = "SELECT COUNT(*) as total FROM " . $this->table;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }

    /**
     * Obtener resumen del día
     */
    public function getDailySummary($date = null)
    {
        if (!$date) {
            $date = date('Y-m-d');
        }

        $query = "SELECT 
                    ISNULL(SUM(CASE WHEN payment_method = 'cash' THEN total ELSE 0 END), 0) as cash_sales,
                    ISNULL(SUM(CASE WHEN payment_method = 'card' THEN total ELSE 0 END), 0) as card_sales,
                    ISNULL(SUM(CASE WHEN payment_method = 'transfer' THEN total ELSE 0 END), 0) as transfer_sales,
                    COUNT(*) as total_sales,
                    SUM(total) as total_amount
                  FROM sales 
                  WHERE CAST(created_at AS DATE) = :date 
                    AND is_void = 0";

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':date', $date);
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Obtener todo el historial sin paginación (para exportar)
     */
    public function getAllHistory()
    {
        try {
            $query = "SELECT cr.*, 
                  u1.full_name as user_name,
                  u2.full_name as closed_by_name
                  FROM " . $this->table . " cr
                  LEFT JOIN users u1 ON cr.user_id = u1.id
                  LEFT JOIN users u2 ON cr.closed_by = u2.id
                  ORDER BY cr.opening_date DESC";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en getAllHistory: " . $e->getMessage());
            return [];
        }
    }

    public function getHistoryByDate($startDate = null, $endDate = null)
    {
        try {
            $query = "SELECT cr.*, u1.full_name as user_name
                  FROM " . $this->table . " cr
                  LEFT JOIN users u1 ON cr.user_id = u1.id
                  WHERE 1=1";

            if ($startDate && $endDate) {
                $query .= " AND CAST(cr.opening_date AS DATE) BETWEEN :start_date AND :end_date";
            }

            $query .= " ORDER BY cr.opening_date DESC";

            $stmt = $this->conn->prepare($query);

            if ($startDate && $endDate) {
                $stmt->bindParam(':start_date', $startDate);
                $stmt->bindParam(':end_date', $endDate);
            }

            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en getHistoryByDate: " . $e->getMessage());
            return [];
        }
    }


    /**
     * Obtener historial con filtros de fecha
     */
    public function getHistoryWithFilters($limit = 30, $offset = 0, $startDate = null, $endDate = null)
    {
        try {
            $query = "SELECT cr.*, u1.full_name as user_name
                  FROM " . $this->table . " cr
                  LEFT JOIN users u1 ON cr.user_id = u1.id
                  WHERE 1=1";

            if ($startDate && $endDate) {
                $query .= " AND CAST(cr.opening_date AS DATE) BETWEEN :start_date AND :end_date";
            } elseif ($startDate) {
                $query .= " AND CAST(cr.opening_date AS DATE) >= :start_date";
            } elseif ($endDate) {
                $query .= " AND CAST(cr.opening_date AS DATE) <= :end_date";
            }

            $query .= " ORDER BY cr.opening_date DESC";

            $stmt = $this->conn->prepare($query);

            if ($startDate && $endDate) {
                $stmt->bindParam(':start_date', $startDate);
                $stmt->bindParam(':end_date', $endDate);
            } elseif ($startDate) {
                $stmt->bindParam(':start_date', $startDate);
            } elseif ($endDate) {
                $stmt->bindParam(':end_date', $endDate);
            }

            $stmt->execute();
            $allHistory = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return array_slice($allHistory, $offset, $limit);
        } catch (PDOException $e) {
            error_log("Error en getHistoryWithFilters: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Contar total con filtros
     */
    public function getTotalCountWithFilters($startDate = null, $endDate = null)
    {
        try {
            $query = "SELECT COUNT(*) as total FROM " . $this->table . " WHERE 1=1";

            if ($startDate && $endDate) {
                $query .= " AND CAST(opening_date AS DATE) BETWEEN :start_date AND :end_date";
            } elseif ($startDate) {
                $query .= " AND CAST(opening_date AS DATE) >= :start_date";
            } elseif ($endDate) {
                $query .= " AND CAST(opening_date AS DATE) <= :end_date";
            }

            $stmt = $this->conn->prepare($query);

            if ($startDate && $endDate) {
                $stmt->bindParam(':start_date', $startDate);
                $stmt->bindParam(':end_date', $endDate);
            } elseif ($startDate) {
                $stmt->bindParam(':start_date', $startDate);
            } elseif ($endDate) {
                $stmt->bindParam(':end_date', $endDate);
            }

            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row['total'];
        } catch (PDOException $e) {
            error_log("Error en getTotalCountWithFilters: " . $e->getMessage());
            return 0;
        }
    }
}
