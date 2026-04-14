<?php
/**
 * Controlador de Proveedores
 * Archivo: controllers/ProviderController.php
 */

require_once __DIR__ . '/../models/Provider.php';
require_once __DIR__ . '/../config/session.php';

class ProviderController {
    private $provider;
    
    public function __construct() {
        $this->provider = new Provider();
        SessionManager::init();
        
        // Verificar que sea administrador
        if (!SessionManager::isAdmin()) {
            header('Location: /practicas/ferreteria/views/login/index.php');
            exit();
        }
    }
    
    /**
     * Listar proveedores
     */
    public function index() {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? $_GET['search'] : '';
        
        $providers = $this->provider->getAll($page, 15, $search);
        $total = $this->provider->getTotalCount($search);
        $totalPages = ceil($total / 15);
        
        return [
            'providers' => $providers,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
            'search' => $search
        ];
    }
    
    /**
     * Mostrar formulario de creación
     */
    public function create() {
        return [];
    }
    
    /**
     * Guardar nuevo proveedor
     */
    public function store($data) {
        // Validar datos
        $errors = $this->provider->validate($data);
        
        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }
        
        // Crear proveedor
        $result = $this->provider->create($data);
        
        if ($result) {
            return [
                'success' => true,
                'message' => 'Proveedor creado exitosamente'
            ];
        } else {
            return [
                'success' => false,
                'errors' => ['Error al crear el proveedor']
            ];
        }
    }
    
    /**
     * Mostrar formulario de edición
     */
    public function edit($id) {
        $provider = $this->provider->getById($id);
        
        if (!$provider) {
            header('Location: index.php?error=Proveedor no encontrado');
            exit();
        }
        
        return ['provider' => $provider];
    }
    
    /**
     * Actualizar proveedor
     */
    public function update($id, $data) {
        // Validar datos
        $errors = $this->provider->validate($data, true, $id);
        
        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }
        
        // Actualizar proveedor
        $result = $this->provider->update($id, $data);
        
        if ($result) {
            return [
                'success' => true,
                'message' => 'Proveedor actualizado exitosamente'
            ];
        } else {
            return [
                'success' => false,
                'errors' => ['Error al actualizar el proveedor']
            ];
        }
    }
    
    /**
     * Eliminar proveedor
     */
    public function delete($id) {
        $result = $this->provider->delete($id);
        
        if ($result) {
            return [
                'success' => true,
                'message' => 'Proveedor eliminado exitosamente'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Error al eliminar el proveedor'
            ];
        }
    }
    
    /**
     * Obtener todos los proveedores activos (para selects)
     */
    public function getAllActive() {
        return $this->provider->getAllActive();
    }
}
?>