<?php

/**
 * Controlador de Autenticación
 * Archivo: controllers/AuthController.php
 */

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../config/session.php';

class AuthController
{
    private $user;

    public function __construct()
    {
        $this->user = new User();
        SessionManager::init();
    }

    /**
     * Procesar login
     */
    public function login($username, $password)
    {
        if (empty($username) || empty($password)) {
            return [
                'success' => false,
                'message' => 'Por favor, complete todos los campos'
            ];
        }

        $user_data = $this->user->login($username, $password);

        if ($user_data) {
            SessionManager::set('user_id', $user_data['id']);
            SessionManager::set('username', $user_data['username']);
            SessionManager::set('full_name', $user_data['full_name']);
            SessionManager::set('user_email', $user_data['email']);
            SessionManager::set('user_role', $user_data['role']);

            return [
                'success' => true,
                'role' => $user_data['role'],
                'message' => 'Bienvenido ' . $user_data['full_name']
            ];
        } else {
            return [
                'success' => false,
                'message' => 'Usuario o contraseña incorrectos'
            ];
        }
    }

    /**
     * Procesar registro de usuario - NUEVO MÉTODO
     */
    public function register($data)
    {
        // Validar datos
        $errors = $this->user->validateRegistration($data);

        if (!empty($errors)) {
            return [
                'success' => false,
                'errors' => $errors
            ];
        }

        // Verificar si el usuario ya existe
        $this->user->username = $data['username'];
        $this->user->email = $data['email'];

        if ($this->user->usernameExists()) {
            return [
                'success' => false,
                'errors' => ['El nombre de usuario o email ya está registrado']
            ];
        }

        // Preparar datos para registro
        $this->user->username = $data['username'];
        $this->user->password = $data['password'];
        $this->user->email = $data['email'];
        $this->user->full_name = $data['full_name'];
        $this->user->role = $data['role'];

        // Registrar usuario
        if ($this->user->register()) {
            return [
                'success' => true,
                'message' => 'Usuario registrado exitosamente. Ahora puede iniciar sesión.'
            ];
        } else {
            return [
                'success' => false,
                'errors' => ['Error al registrar el usuario']
            ];
        }
    }

    /**
     * Cerrar sesión
     */
    public function logout()
    {
        SessionManager::destroy();
        header('Location: /practicas/punto-venta/views/login/index.php');
        exit();
    }

    /**
     * Verificar si el usuario está autenticado
     */
    public function checkAuth()
    {
        if (!SessionManager::isAuthenticated()) {
            header('Location: /practicas/punto-venta/views/login/index.php');
            exit();
        }
    }

    /**
     * Verificar rol específico
     */
    public function checkRole($requiredRole)
    {
        $this->checkAuth();

        if (SessionManager::get('user_role') !== $requiredRole) {
            if (SessionManager::isAdmin()) {
                header('Location: /practicas/punto-venta/views/admin/dashboard.php');
            } else {
                header('Location: /practicas/punto-venta/views/user/dashboard.php');
            }
            exit();
        }
    }
}
