<?php

/**
 * Header común para todas las páginas del admin
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' : ''; ?>Sistema Ferretería</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="/practicas/punto-venta/assets/css/admin.css">
    <?php if (isset($extra_css)): ?>
    <link rel="stylesheet" href="/practicas/punto-venta/assets/css/<?php echo $extra_css; ?>">
    <?php endif; ?>
</head>

<body>