<?php

/**
 * Constantes globales del sistema
 * Archivo: config/constants.php
 */

// Rutas del sistema
define('BASE_PATH', dirname(__DIR__));
define('BASE_URL', 'http://localhost/practicas/punto-venta');

// Configuración de la aplicación
define('APP_NAME', 'Punto de Venta');
define('APP_VERSION', '1.0.0');
define('APP_SLOGAN', 'Sistema de Gestión de Ventas');

// Configuración de impuestos
define('TAX_RATE', 0.18); // 18% ITBIS en República Dominicana

// Configuración de archivos
define('UPLOAD_PATH', BASE_PATH . '/uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB

// Formatos
define('DATE_FORMAT', 'Y-m-d');
define('DATETIME_FORMAT', 'Y-m-d H:i:s');
define('CURRENCY_SYMBOL', 'RD$');

// Configuración de paginación
define('ITEMS_PER_PAGE', 15);

// Roles de usuario
define('ROLE_ADMIN', 'admin');
define('ROLE_USER', 'user');

// Estados
define('STATUS_ACTIVE', 1);
define('STATUS_INACTIVE', 0);

// Configuración de logs
define('LOG_PATH', BASE_PATH . '/logs/');
define('LOG_LEVEL', 'debug');

// Configuración de sesión
define('SESSION_TIMEOUT', 3600); // 1 hora

/**
 * Función para debugging
 */
function debug($data, $die = false)
{
    echo '<pre>';
    print_r($data);
    echo '</pre>';
    if ($die) die();
}
