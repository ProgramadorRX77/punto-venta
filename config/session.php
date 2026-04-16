<?php

/**
 * Manejo de sesiones y autenticación
 * Archivo: config/session.php
 */

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class SessionManager
{

    /**
     * Inicia la sesión si no está iniciada
     */
    public static function init()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Establece un valor en la sesión
     */
    public static function set($key, $value)
    {
        $_SESSION[$key] = $value;
    }

    /**
     * Obtiene un valor de la sesión
     */
    public static function get($key, $default = null)
    {
        return isset($_SESSION[$key]) ? $_SESSION[$key] : $default;
    }

    /**
     * Elimina un valor de la sesión
     */
    public static function delete($key)
    {
        unset($_SESSION[$key]);
    }

    /**
     * Destruye toda la sesión - CORREGIDO
     */
    public static function destroy()
    {
        // Limpiar todas las variables de sesión
        $_SESSION = array();

        // Destruir la sesión
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        // Eliminar la cookie de sesión
        if (isset($_COOKIE[session_name()])) {
            setcookie(session_name(), '', time() - 3600, '/');
        }
    }

    /**
     * Verifica si el usuario está autenticado
     */
    public static function isAuthenticated()
    {
        return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
    }

    /**
     * Verifica si el usuario es administrador
     */
    public static function isAdmin()
    {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
    }

    /**
     * Verifica si el usuario es usuario normal
     */
    public static function isUser()
    {
        return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'user';
    }

    /**
     * Obtiene los datos del usuario actual
     */
    public static function getCurrentUser()
    {
        return [
            'id' => self::get('user_id'),
            'username' => self::get('username'),
            'full_name' => self::get('full_name'),
            'role' => self::get('user_role'),
            'email' => self::get('user_email')
        ];
    }

    /**
     * Verifica si el usuario tiene acceso a una página
     */
    public static function checkAccess($requiredRole = null)
    {
        self::init();

        if (!self::isAuthenticated()) {
            header('Location: /practicas/punto-venta/views/login/index.php');
            exit();
        }

        if ($requiredRole && self::get('user_role') !== $requiredRole) {
            if (self::isAdmin()) {
                header('Location: /practicas/punto-venta/views/admin/dashboard.php');
            } else {
                header('Location: /practicas/punto-venta/views/user/dashboard.php');
            }
            exit();
        }
    }

    /**
     * Establece mensajes flash
     */
    public static function setFlash($type, $message)
    {
        $_SESSION['flash'] = [
            'type' => $type,
            'message' => $message,
            'timestamp' => time()
        ];
    }

    /**
     * Obtiene y elimina mensajes flash
     */
    public static function getFlash()
    {
        if (isset($_SESSION['flash'])) {
            $flash = $_SESSION['flash'];
            unset($_SESSION['flash']);
            return $flash;
        }
        return null;
    }
}
