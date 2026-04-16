<?php

/**
 * Controlador de Clientes
 * Archivo: controllers/ClientController.php
 */

require_once __DIR__ . '/../models/Client.php';
require_once __DIR__ . '/../config/session.php';

class ClientController
{
    private $client;

    public function __construct()
    {
        $this->client = new Client();
        SessionManager::init();

        // Verificar autenticación
        if (!SessionManager::isAuthenticated()) {
            header('Location: /practicas/punto-venta/views/login/index.php');
            exit();
        }
    }

    /**
     * Listar clientes
     */
    public function index()
    {
        $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
        $search = isset($_GET['search']) ? $_GET['search'] : '';

        $clients = $this->client->getAll($page, 15, $search);
        $total = $this->client->getTotalCount($search);
        $totalPages = ceil($total / 15);

        return [
            'clients' => $clients,
            'currentPage' => $page,
            'totalPages' => $totalPages,
            'total' => $total,
            'search' => $search
        ];
    }

    /**
     * Ver detalle de cliente
     */
    public function view($id)
    {
        $client = $this->client->getById($id);

        if (!$client) {
            header('Location: index.php?error=Cliente no encontrado');
            exit();
        }

        $purchases = $this->client->getPurchaseHistory($id);
        $summary = $this->client->getSummary($id);

        return [
            'client' => $client,
            'purchases' => $purchases,
            'summary' => $summary
        ];
    }

    /**
     * Mostrar formulario de creación
     */
    public function create()
    {
        return [];
    }

    /**
     * Guardar nuevo cliente
     */
    public function store($data)
    {
        // Validar datos
        $errors = $this->client->validate($data);

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }

        // Crear cliente
        $id = $this->client->create($data);

        if ($id) {
            return [
                'success' => true,
                'message' => 'Cliente creado exitosamente',
                'id' => $id
            ];
        } else {
            return [
                'success' => false,
                'errors' => ['Error al crear el cliente']
            ];
        }
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit($id)
    {
        $client = $this->client->getById($id);

        if (!$client) {
            header('Location: index.php?error=Cliente no encontrado');
            exit();
        }

        return ['client' => $client];
    }

    /**
     * Actualizar cliente
     */
    public function update($id, $data)
    {
        // Validar datos
        $errors = $this->client->validate($data, true, $id);

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }

        // Actualizar cliente
        $result = $this->client->update($id, $data);

        if ($result) {
            return [
                'success' => true,
                'message' => 'Cliente actualizado exitosamente'
            ];
        } else {
            return [
                'success' => false,
                'errors' => ['Error al actualizar el cliente']
            ];
        }
    }

    /**
     * Eliminar cliente
     */
    public function delete($id)
    {
        // Verificar si el cliente tiene compras
        $summary = $this->client->getSummary($id);

        if ($summary['total_purchases'] > 0) {
            return [
                'success' => false,
                'message' => 'No se puede eliminar el cliente porque tiene compras registradas'
            ];
        }

        $result = $this->client->delete($id);

        if ($result) {
            return [
                'success' => true,
                'message' => 'Cliente eliminado exitosamente'
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Error al eliminar el cliente'
            ];
        }
    }

    /**
     * Buscar clientes (API)
     */
    public function search($term)
    {
        return $this->client->search($term, 10);
    }
}
