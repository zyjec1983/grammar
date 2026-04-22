<?php
/**
 * Grammar App - Configuración principal
 */

// Zona horaria
date_default_timezone_set('America/Guayaquil');

// RUTAS DEL SISTEMA (para uso interno de PHP)
define('ROOT_PATH', dirname(__DIR__));               // grammar/
define('SRC_PATH', ROOT_PATH . '/src');
define('VIEW_PATH', SRC_PATH . '/views');
define('DATA_PATH', ROOT_PATH . '/data');
define('PUBLIC_PATH', ROOT_PATH . '/public');
define('ASSETS_PATH', PUBLIC_PATH . '/assets');

// BASE URL (para usar en HTML, CSS, JS, enlaces)
// IMPORTANTE: Cambia esto si tu proyecto está en otra carpeta o dominio
define('BASE_URL', 'http://localhost/grammar/public/');
define('ASSETS_URL', BASE_URL . 'assets');

// Entorno
define('ENV', 'development'); // 'production' para subir a InfinityFree