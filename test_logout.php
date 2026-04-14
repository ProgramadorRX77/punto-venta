<?php
session_start();

echo "<h1>Prueba de Logout</h1>";

// Mostrar estado de la sesión antes
echo "<h2>Antes de cerrar sesión:</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Cerrar sesión
session_destroy();
$_SESSION = array();

// Eliminar cookie
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

echo "<h2>Después de cerrar sesión:</h2>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

echo "<br><a href='views/login/index.php'>Ir al Login</a>";
