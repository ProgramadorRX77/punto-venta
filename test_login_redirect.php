<?php
session_start();

echo "<h1>Prueba de Redirección de Login</h1>";

// Simular login
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin01';
$_SESSION['full_name'] = 'Administrador';
$_SESSION['user_role'] = 'admin';

echo "<p>Sesión iniciada correctamente</p>";
echo "<pre>";
print_r($_SESSION);
echo "</pre>";

// Redirigir
header('Location: /practicas/ferreteria/views/admin/dashboard.php');
exit();
