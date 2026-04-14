<?php

/**
 * Modelo de Proveedor
 * Archivo: models/Provider.php
 */

require_once __DIR__ . '/../config/database.php';

class Provider
{
    private $conn;
    private $table = 'providers';

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Obtener todos los proveedores con paginación - CORREGIDO
     */
    public function getAll($page = 1, $limit = 15, $search = '')
    {
        $offset = ($page - 1) * $limit;

        try {
            $query = "SELECT * FROM " . $this->table;

            if (!empty($search)) {
                $query .= " WHERE company_name LIKE '%" . addslashes($search) . "%' 
                           OR rnc LIKE '%" . addslashes($search) . "%'";
            }

            $query .= " ORDER BY company_name ASC";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $allProviders = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return array_slice($allProviders, $offset, $limit);
        } catch (PDOException $e) {
            error_log("Error en getAll: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Contar total de proveedores - CORREGIDO
     */
    public function getTotalCount($search = '')
    {
        try {
            $query = "SELECT COUNT(*) as total FROM " . $this->table;

            if (!empty($search)) {
                $query .= " WHERE company_name LIKE '%" . addslashes($search) . "%' 
                           OR rnc LIKE '%" . addslashes($search) . "%'";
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
     * Obtener proveedor por ID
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
     * Obtener todos los proveedores activos (para selects)
     */
    public function getAllActive()
    {
        try {
            $query = "SELECT id, company_name, rnc FROM " . $this->table . " WHERE is_active = 1 ORDER BY company_name";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en getAllActive: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Crear proveedor
     */
    public function create($data)
    {
        try {
            $query = "INSERT INTO " . $this->table . " 
                      (rnc, company_name, contact_name, phone, email, address) 
                      VALUES 
                      (:rnc, :company_name, :contact_name, :phone, :email, :address)";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':rnc', $data['rnc']);
            $stmt->bindParam(':company_name', $data['company_name']);
            $stmt->bindParam(':contact_name', $data['contact_name']);
            $stmt->bindParam(':phone', $data['phone']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':address', $data['address']);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en create: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar proveedor
     */
    public function update($id, $data)
    {
        try {
            $query = "UPDATE " . $this->table . " 
                      SET rnc = :rnc, 
                          company_name = :company_name, 
                          contact_name = :contact_name, 
                          phone = :phone, 
                          email = :email, 
                          address = :address 
                      WHERE id = :id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':rnc', $data['rnc']);
            $stmt->bindParam(':company_name', $data['company_name']);
            $stmt->bindParam(':contact_name', $data['contact_name']);
            $stmt->bindParam(':phone', $data['phone']);
            $stmt->bindParam(':email', $data['email']);
            $stmt->bindParam(':address', $data['address']);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en update: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar proveedor (soft delete)
     */
    public function delete($id)
    {
        try {
            $query = "UPDATE " . $this->table . " SET is_active = 0 WHERE id = :id";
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
     * Validar datos del proveedor
     */
    public function validate($data, $isUpdate = false, $id = null)
    {
        $errors = [];

        if (empty($data['rnc'])) {
            $errors[] = "El RNC es requerido";
        } elseif (strlen($data['rnc']) !== 11) {
            $errors[] = "El RNC debe tener 11 dígitos";
        } elseif (!$isUpdate && !$this->validateRnc($data['rnc'])) {
            $errors[] = "El RNC ya está registrado";
        } elseif ($isUpdate && !$this->validateRnc($data['rnc'], $id)) {
            $errors[] = "El RNC ya está registrado";
        }

        if (empty($data['company_name'])) {
            $errors[] = "El nombre de la empresa es requerido";
        }

        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "El email no es válido";
        }

        return $errors;
    }
}
