<?php

/**
 * Controlador de Productos
 * Archivo: controllers/ProductController.php
 */

require_once __DIR__ . '/../models/Product.php';
require_once __DIR__ . '/../models/Provider.php';
require_once __DIR__ . '/../config/session.php';

class ProductController
{
    private $product;
    private $provider;

    public function __construct()
    {
        $this->product = new Product();
        $this->provider = new Provider();
        SessionManager::init();

        if (!SessionManager::isAdmin()) {
            header('Location: /practicas/punto-venta/views/login/index.php');
            exit();
        }
    }

    /**
     * Listar productos
     */
    public function index()
    {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? $_GET['search'] : '';

        $products = $this->product->getAll($page, 15, $search);
        $total = $this->product->getTotalCount($search);
        $totalPages = ceil($total / 15);

        return [
            'products' => $products,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
            'search' => $search
        ];
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        $providers = $this->provider->getAllActive();
        return ['providers' => $providers];
    }

    /**
     * Guardar nuevo producto
     */
    public function store($data, $imageFile = null)
    {
        $errors = $this->product->validate($data);

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }

        $existing = $this->product->getByCode($data['code']);
        if ($existing) {
            return [
                'success' => false,
                'errors' => ['El código de producto ya existe']
            ];
        }

        $data['is_active'] = isset($data['is_active']) ? 1 : 0;
        $data['stock'] = $data['stock'] ?? 0;
        $data['min_stock'] = $data['min_stock'] ?? 5;

        $result = $this->product->create($data, $imageFile);

        if ($result) {
            return [
                'success' => true,
                'message' => 'Producto creado exitosamente'
            ];
        } else {
            return [
                'success' => false,
                'errors' => ['Error al crear el producto']
            ];
        }
    }

    /**
     * Mostrar formulario de edición - CORREGIDO
     */
    public function edit($id)
    {
        $product = $this->product->getById($id);
        $providers = $this->provider->getAllActive();

        // Verificar que el producto existe
        if (is_null($product) || $product === false) {
            header('Location: index.php?error=Producto no encontrado');
            exit();
        }

        return [
            'product' => $product,
            'providers' => $providers
        ];
    }

    /**
     * Actualizar producto - CORREGIDO
     */
    public function update($id, $data, $imageFile = null)
    {
        // Validar datos
        $errors = $this->product->validate($data);

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }

        // Verificar código único (excluyendo el actual)
        $existing = $this->product->getByCode($data['code']);
        if ($existing && isset($existing['id']) && $existing['id'] != $id) {
            return [
                'success' => false,
                'errors' => ['El código de producto ya existe']
            ];
        }

        // Preparar datos
        $data['is_active'] = isset($data['is_active']) ? 1 : 0;

        // Obtener el producto actual
        $currentProduct = $this->product->getById($id);

        // Verificar que el producto existe
        if (is_null($currentProduct) || $currentProduct === false) {
            return [
                'success' => false,
                'errors' => ['Producto no encontrado']
            ];
        }

        // Manejar la imagen
        if ($imageFile && $imageFile['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->product->uploadImage($imageFile, $data['code']);
            if ($uploadResult['success']) {
                $data['image_url'] = $uploadResult['filename'];
            }
        } else {
            $data['image_url'] = $currentProduct['image_url'] ?? null;
        }

        // Actualizar producto
        $result = $this->product->update($id, $data);

        if ($result) {
            return [
                'success' => true,
                'message' => 'Producto actualizado exitosamente'
            ];
        } else {
            return [
                'success' => false,
                'errors' => ['Error al actualizar el producto']
            ];
        }
    }

    /**
     * Eliminar producto
     */
    public function delete($id)
    {
        $result = $this->product->delete($id);

        if ($result) {
            return [
                'success' => true,
                'message' => 'Producto eliminado exitosamente'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Error al eliminar el producto'
            ];
        }
    }

    /**
     * Actualizar stock
     */
    public function updateStock($id, $quantity, $reason = '')
    {
        if ($quantity == 0) {
            return [
                'success' => false,
                'message' => 'La cantidad debe ser diferente de 0'
            ];
        }

        // Verificar que el producto existe
        $product = $this->product->getById($id);
        if (is_null($product) || $product === false) {
            return [
                'success' => false,
                'message' => 'Producto no encontrado'
            ];
        }

        $newStock = $product['stock'] + $quantity;

        if ($newStock < 0) {
            return [
                'success' => false,
                'message' => 'No hay suficiente stock disponible'
            ];
        }

        // Actualizar stock directamente
        $query = "UPDATE products SET stock = :stock WHERE id = :id";
        $conn = $this->product->conn;
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':stock', $newStock);
        $stmt->bindParam(':id', $id);

        if ($stmt->execute()) {
            return [
                'success' => true,
                'message' => 'Stock actualizado exitosamente'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Error al actualizar el stock'
            ];
        }
    }

    /**
     * Obtener productos con stock bajo
     */
    public function getLowStock()
    {
        return $this->product->getLowStock();
    }
}
