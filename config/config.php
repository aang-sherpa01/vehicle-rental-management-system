<?php
declare(strict_types=1);

ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_samesite', 'Lax');

$IS_HTTPS = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
if ($IS_HTTPS) {
  ini_set('session.cookie_secure', '1');
}

define('APP_NAME', 'Vehicle Rental Management');


$scriptDir = dirname($_SERVER['SCRIPT_NAME']); 
define('BASE_URL', rtrim($scriptDir, '/'));

/* Database */
define('DB_HOST', 'localhost');
define('DB_NAME', 'np03cs4a240027');
define('DB_USER', 'np03cs4a240027');
define('DB_PASS', 'Bs2KlGmafN');
