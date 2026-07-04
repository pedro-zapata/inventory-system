<?php

require_once __DIR__ . '/../../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Core\Session;

$dotenv = Dotenv::createImmutable(__DIR__ . '/../..');
$dotenv->load();

// Fuente única de verdad para la URL base del proyecto.
// Si cambias de carpeta, dominio o pasas a producción, solo se toca el .env
define('BASE_URL', rtrim($_ENV['APP_URL'] ?? 'http://localhost', '/'));

Session::start();