<?php
// app/config/Constants.php

// 1. Credenciales de Base de Datos
define('DB_HOST', 'localhost');
define('DB_USER', 'mtvawards-user'); 
define('DB_PASS', 'mtvawardspass_2025'); 
define('DB_NAME', 'mtvawards'); 
define('DB_CHARSET', 'utf8mb4');

// 2. URL Web (Para enlaces y src de imágenes en HTML)
// Asegúrate de que termine con /
define('BASE_URL', 'http://localhost/prueba/'); 

// 3. Rutas Físicas del Sistema (Para que PHP encuentre los archivos con file_exists)
// ESTO ES LO QUE TE FALTA:
define('DS', DIRECTORY_SEPARATOR); // Detecta si es / o \ según Windows/Linux
define('ROOT_PATH', dirname(dirname(dirname(__FILE__))) . DS); 
?>