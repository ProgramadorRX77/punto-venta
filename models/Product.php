<?php
require_once __DIR__ . '/../config/database.php';

class Product
{
    private $conn;
    private $table = 'products';
    private $uploadPath;

    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
        $this->uploadPath = __DIR__ . '/../uploads/products/';

        if (!file_exists($this->uploadPath)) {
            mkdir($this->uploadPath, 0777, true);
        }
    }

    /**
     * Validar datos del producto
     */
    public function validate($data)
    {
        $errors = [];

        if (empty($data['code'])) {
            $errors[] = "El código del producto es requerido";
        } elseif (strlen($data['code']) > 50) {
            $errors[] = "El código no puede exceder 50 caracteres";
        }

        if (empty($data['name'])) {
            $errors[] = "El nombre del producto es requerido";
        } elseif (strlen($data['name']) < 3) {
            $errors[] = "El nombre debe tener al menos 3 caracteres";
        }

        if (empty($data['price']) || $data['price'] <= 0) {
            $errors[] = "El precio debe ser mayor a 0";
        } elseif (!is_numeric($data['price'])) {
            $errors[] = "El precio debe ser un número válido";
        }

        if (!isset($data['stock']) || $data['stock'] < 0) {
            $errors[] = "El stock no puede ser negativo";
        }

        if (isset($data['min_stock']) && $data['min_stock'] < 0) {
            $errors[] = "El stock mínimo no puede ser negativo";
        }

        return $errors;
    }

    /**
     * Obtener todos los productos con paginación
     */
    public function getAll($page = 1, $limit = 15, $search = '')
    {
        $offset = ($page - 1) * $limit;

        try {
            $query = "SELECT p.*, pr.company_name as provider_name, c.name as category_name 
                      FROM " . $this->table . " p
                      LEFT JOIN providers pr ON p.provider_id = pr.id
                      LEFT JOIN categories c ON p.category_id = c.id";

            if (!empty($search)) {
                $query .= " WHERE p.name LIKE '%" . addslashes($search) . "%' 
                           OR p.code LIKE '%" . addslashes($search) . "%'";
            }

            $query .= " ORDER BY p.id DESC";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $allProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

            return array_slice($allProducts, $offset, $limit);
        } catch (PDOException $e) {
            error_log("Error en getAll: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Contar total de productos
     */
    public function getTotalCount($search = '')
    {
        try {
            $query = "SELECT COUNT(*) as total FROM " . $this->table;

            if (!empty($search)) {
                $query .= " WHERE name LIKE '%" . addslashes($search) . "%' 
                           OR code LIKE '%" . addslashes($search) . "%'";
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
     * Obtener producto por ID - CORREGIDO
     */
    public function getById($id)
    {
        try {
            $query = "SELECT p.*, pr.company_name as provider_name, c.name as category_name 
                      FROM " . $this->table . " p
                      LEFT JOIN providers pr ON p.provider_id = pr.id
                      LEFT JOIN categories c ON p.category_id = c.id
                      WHERE p.id = :id";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result === false) {
                return null;
            }

            return $result;
        } catch (PDOException $e) {
            error_log("Error en getById: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Obtener producto por código
     */
    public function getByCode($code)
    {
        try {
            $query = "SELECT id, code, name, price, stock, image_url 
                      FROM " . $this->table . " 
                      WHERE code = :code AND is_active = 1";

            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':code', $code);
            $stmt->execute();

            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($product) {
                return [
                    'id' => $product['id'],
                    'code' => $product['code'],
                    'name' => $product['name'],
                    'price' => floatval($product['price']),
                    'stock' => intval($product['stock'])
                ];
            }
            return null;
        } catch (PDOException $e) {
            error_log("Error en getByCode: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Obtener productos con stock bajo
     */
    public function getLowStock()
    {
        try {
            $query = "SELECT * FROM " . $this->table . " 
                      WHERE stock <= min_stock AND is_active = 1 
                      ORDER BY stock ASC";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en getLowStock: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Buscar productos activos para el POS
     */
    public function searchActiveProducts($term = '')
    {
        try {
            $query = "SELECT id, code, name, price, stock, image_url 
                      FROM " . $this->table . " 
                      WHERE is_active = 1 AND stock > 0";

            if (!empty($term)) {
                $query .= " AND (name LIKE '%" . addslashes($term) . "%' 
                           OR code LIKE '%" . addslashes($term) . "%')";
            }

            $query .= " ORDER BY name ASC";

            $stmt = $this->conn->prepare($query);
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
        } catch (PDOException $e) {
            error_log("Error en searchActiveProducts: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener todos los productos activos para el POS
     */
    public function getAllProductsForPOS()
    {
        return $this->searchActiveProducts('');
    }

    /**
     * Crear nuevo producto
     */
    public function create($data, $imageFile = null)
    {
        try {
            $imageFilename = null;
            if ($imageFile && $imageFile['error'] === UPLOAD_ERR_OK) {
                $uploadResult = $this->uploadImage($imageFile, $data['code']);
                if ($uploadResult['success']) {
                    $imageFilename = $uploadResult['filename'];
                }
            }

            $query = "INSERT INTO " . $this->table . " 
                      (code, name, description, price, stock, min_stock, provider_id, category_id, image_url, is_active) 
                      VALUES 
                      (:code, :name, :description, :price, :stock, :min_stock, :provider_id, :category_id, :image_url, :is_active)";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':code', $data['code']);
            $stmt->bindParam(':name', $data['name']);
            $stmt->bindParam(':description', $data['description']);
            $stmt->bindParam(':price', $data['price']);
            $stmt->bindParam(':stock', $data['stock']);
            $stmt->bindParam(':min_stock', $data['min_stock']);
            $stmt->bindParam(':provider_id', $data['provider_id']);
            $stmt->bindParam(':category_id', $data['category_id']);
            $stmt->bindParam(':image_url', $imageFilename);
            $stmt->bindParam(':is_active', $data['is_active']);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en create: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar producto
     */
    public function update($id, $data)
    {
        try {
            $query = "UPDATE " . $this->table . " 
                      SET code = :code, 
                          name = :name, 
                          description = :description, 
                          price = :price, 
                          stock = :stock, 
                          min_stock = :min_stock, 
                          provider_id = :provider_id, 
                          category_id = :category_id, 
                          image_url = :image_url, 
                          is_active = :is_active 
                      WHERE id = :id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':code', $data['code']);
            $stmt->bindParam(':name', $data['name']);
            $stmt->bindParam(':description', $data['description']);
            $stmt->bindParam(':price', $data['price']);
            $stmt->bindParam(':stock', $data['stock']);
            $stmt->bindParam(':min_stock', $data['min_stock']);
            $stmt->bindParam(':provider_id', $data['provider_id']);
            $stmt->bindParam(':category_id', $data['category_id']);
            $stmt->bindParam(':image_url', $data['image_url']);
            $stmt->bindParam(':is_active', $data['is_active']);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error en update: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar producto (soft delete)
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
     * Subir imagen del producto
     */
    public function uploadImage($file, $productCode)
    {
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
        $maxSize = 5 * 1024 * 1024;

        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'Error al subir la imagen'];
        }

        if (!in_array($file['type'], $allowedTypes)) {
            return ['success' => false, 'message' => 'Tipo de archivo no permitido'];
        }

        if ($file['size'] > $maxSize) {
            return ['success' => false, 'message' => 'El archivo es demasiado grande'];
        }

        $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
        $filename = $productCode . '_' . uniqid() . '.' . $extension;
        $filepath = $this->uploadPath . $filename;

        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            return ['success' => true, 'filename' => $filename];
        }

        return ['success' => false, 'message' => 'Error al guardar la imagen'];
    }


    /**
     * Obtener resumen del inventario
     */
    public function getInventorySummary()
    {
        try {
            $query = "SELECT 
                    COUNT(*) as total_products,
                    SUM(stock) as total_stock,
                    SUM(stock * price) as total_value
                  FROM " . $this->table . " 
                  WHERE is_active = 1";

            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($result === false) {
                return [
                    'total_products' => 0,
                    'total_stock' => 0,
                    'total_value' => 0
                ];
            }

            return $result;
        } catch (PDOException $e) {
            error_log("Error en getInventorySummary: " . $e->getMessage());
            return [
                'total_products' => 0,
                'total_stock' => 0,
                'total_value' => 0
            ];
        }
    }
}
