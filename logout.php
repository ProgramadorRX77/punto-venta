<?php


session_start();
session_destroy();
header('Location: /practicas/punto-venta/views/login/index.php');
exit();


/**
 * Cierre de sesión
 * Archivo: logout.php
 */

// Iniciar sesión si no está iniciada
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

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

// Redirigir al login
header('Location: /practicas/punto-venta/views/login/index.php');
exit();
