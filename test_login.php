<?php

/**
 * Archivo de prueba para verificar el login
 * URL: http://localhost/ferreteria/test_login.php
 */

require_once 'config/session.php';

echo "<h1>Prueba de Login</h1>";

// Verificar si hay sesión activa
if (SessionManager::isAuthenticated()) {
    echo "<h2 style='color: green;'>✅ Sesión activa</h2>";
    echo "<pre>";
    echo "ID Usuario: " . SessionManager::get('user_id') . "\n";
    echo "Username: " . SessionManager::get('username') . "\n";
    echo "Nombre: " . SessionManager::get('full_name') . "\n";
    echo "Email: " . SessionManager::get('user_email') . "\n";
    echo "Rol: " . SessionManager::get('user_role') . "\n";
    echo "</pre>";

    echo "<br><a href='controllers/AuthController.php?action=logout'>Cerrar sesión</a>";
} else {
    echo "<h2 style='color: red;'>❌ No hay sesión activa</h2>";
    echo "<a href='views/login/index.php'>Ir al login</a>";
}

// Mostrar todas las variables de sesión
echo "<h3>Todas las variables de sesión:</h3>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";