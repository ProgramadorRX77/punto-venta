<?php

/**
 * Modelo de Cliente
 * Archivo: models/Client.php
 */

require_once __DIR__ . '/../config/database.php';

class Client
{
    private $conn;
    private $table = 'clients';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Obtener todos los clientes con paginación - CORREGIDO
     */
    public function getAll($page = 1, $limit = 15, $search = '')
    {
        $offset = ($page - 1) * $limit;

        try {
            $query = "SELECT * FROM " . $this->table;

            if (!empty($search)) {
                $query .= " WHERE name LIKE '%" . addslashes($search) . "%' 
                           OR rnc LIKE '%" . addslashes($search) . "%' 
                           OR phone LIKE '%" . addslashes($search) . "%' 
                           OR email LIKE '%" . addslashes($search) . "%'";
            }

            $query .= " ORDER BY name ASC";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $allClients = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return array_slice($allClients, $offset, $limit);
        } catch (PDOException $e) {
            error_log("Error en getAll: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Contar total de clientes - CORREGIDO
     */
    public function getTotalCount($search = '')
    {
        try {
            $query = "SELECT COUNT(*) as total FROM " . $this->table;

            if (!empty($search)) {
                $query .= " WHERE name LIKE '%" . addslashes($search) . "%' 
                           OR rnc LIKE '%" . addslashes($search) . "%' 
                           OR phone LIKE '%" . addslashes($search) . "%' 
                           OR email LIKE '%" . addslashes($search) . "%'";
            }

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            return $row['total'];
        } catch (PDOException $e) {
            error_log("Error en getTotalCount: " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Obtener cliente por ID
     */
    public function getById($id)
    {
        try {
            $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en getById: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Obtener cliente por RNC
     */
    public function getByRnc($rnc)
    {
        try {
            $query = "SELECT * FROM " . $this->table . " WHERE rnc = :rnc";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':rnc', $rnc);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en getByRnc: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Buscar clientes (para autocomplete)
     */
    public function search($term, $limit = 10)
    {
        try {
            $query = "SELECT id, name, rnc, phone, email 
                      FROM " . $this->table . " 
                      WHERE name LIKE :term OR rnc LIKE :term OR phone LIKE :term
                      ORDER BY name ASC";

            $stmt = $this->conn->prepare($query);
            $searchTerm = "%$term%";
            $stmt->bindParam(':term', $searchTerm);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en search: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener historial de compras del cliente
     */
    public function getPurchaseHistory($clientId, $limit = 10)
    {
        try {
            $query = "SELECT s.*, u.full_name as seller_name
                      FROM sales s
                      LEFT JOIN users u ON s.user_id = u.id
                      WHERE s.client_id = :client_id AND s.is_void = 0
                      ORDER BY s.created_at DESC";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':client_id', $clientId);
            $stmt->execute();

            $sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($sales as &$sale) {
                $query = "SELECT sd.*, p.name as product_name, p.code
                          FROM sale_details sd
                          LEFT JOIN products p ON sd.product_id = p.id
                          WHERE sd.sale_id = :sale_id";

                $stmt = $this->conn->prepare($query);
                $stmt->bindParam(':sale_id', $sale['id']);
                $stmt->execute();
                $sale['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
            }

            return $sales;
        } catch (PDOException $e) {
            error_log("Error en getPurchaseHistory: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener resumen del cliente
     */
    public function getSummary($clientId)
    {
        try {
            $query = "SELECT 
                        COUNT(s.id) as total_purchases,
                        ISNULL(SUM(s.total), 0) as total_spent,
                        ISNULL(AVG(s.total), 0) as average_ticket,
                        MAX(s.created_at) as last_purchase
                      FROM sales s
                      WHERE s.client_id = :client_id AND s.is_void = 0";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':client_id', $clientId);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en getSummary: " . $e->getMessage());
            return [
                'total_purchases' => 0,
                'total_spent' => 0,
                'average_ticket' => 0,
                'last_purchase' => null
            ];
        }
    }

    /**
     * Crear nuevo cliente
     */
    public function create($data)
    {
        try {
            $query = "INSERT INTO " . $this->table . " 
                      (rnc, name, email, phone, address) 
                      VALUES 
                      (:rnc, :name, :email, :phone, :address)";

            $stmt = $this->conn->prepare($query);

            $rnc = !empty($data['rnc']) ? htmlspecialchars(strip_tags($data['rnc'])) : null;
            $name = htmlspecialchars(strip_tags($data['name']));
            $email = !empty($data['email']) ? htmlspecialchars(strip_tags($data['email'])) : null;
            $phone = !empty($data['phone']) ? htmlspecialchars(strip_tags($data['phone'])) : null;
            $address = !empty($data['address']) ? htmlspecialchars(strip_tags($data['address'])) : null;

            $stmt->bindParam(':rnc', $rnc);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':address', $address);

            if ($stmt->execute()) {
                return $this->conn->lastInsertId();
            }
            return false;
        } catch (PDOException $e) {
            error_log("Error en create: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar cliente
     */
    public function update($id, $data)
    {
        try {
            $query = "UPDATE " . $this->table . " 
                      SET rnc = :rnc, 
                          name = :name, 
                          email = :email, 
                          phone = :phone, 
                          address = :address 
                      WHERE id = :id";

            $stmt = $this->conn->prepare($query);

            $rnc = !empty($data['rnc']) ? htmlspecialchars(strip_tags($data['rnc'])) : null;
            $name = htmlspecialchars(strip_tags($data['name']));
            $email = !empty($data['email']) ? htmlspecialchars(strip_tags($data['email'])) : null;
            $phone = !empty($data['phone']) ? htmlspecialchars(strip_tags($data['phone'])) : null;
            $address = !empty($data['address']) ? htmlspecialchars(strip_tags($data['address'])) : null;

            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':rnc', $rnc);
            $stmt->bindParam(':name', $name);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':phone', $phone);
            $stmt->bindParam(':address', $address);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en update: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar cliente
     */
    public function delete($id)
    {
        try {
            $query = "DELETE FROM " . $this->table . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en delete: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Validar RNC único
     */
    public function validateRnc($rnc, $excludeId = null)
    {
        if (empty($rnc)) return true;

        try {
            $query = "SELECT id FROM " . $this->table . " WHERE rnc = :rnc";

            if ($excludeId) {
                $query .= " AND id != :excludeId";
            }

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':rnc', $rnc);

            if ($excludeId) {
                $stmt->bindParam(':excludeId', $excludeId);
            }

            $stmt->execute();
            return $stmt->rowCount() === 0;
        } catch (PDOException $e) {
            error_log("Error en validateRnc: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Validar datos del cliente
     */
    public function validate($data, $isUpdate = false, $id = null)
    {
        $errors = [];

        if (empty($data['name'])) {
            $errors[] = "El nombre del cliente es requerido";
        } elseif (strlen($data['name']) < 3) {
            $errors[] = "El nombre debe tener al menos 3 caracteres";
        }

        if (!empty($data['rnc'])) {
            if (strlen($data['rnc']) !== 11 || !ctype_digit($data['rnc'])) {
                $errors[] = "El RNC debe tener 11 dígitos numéricos";
            } elseif (!$this->validateRnc($data['rnc'], $isUpdate ? $id : null)) {
                $errors[] = "El RNC ya está registrado";
            }
        }

        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "El email no es válido";
        }

        if (!empty($data['phone']) && !preg_match('/^[0-9-+() ]+$/', $data['phone'])) {
            $errors[] = "El teléfono no es válido";
        }

        return $errors;
    }
}
