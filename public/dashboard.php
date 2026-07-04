<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Core\Session;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

Session::start();

if (!Session::isAuthenticated()) {
    header('Location: /inventory-system/public/index.php');
    exit;
}

echo '<h1>Bienvenido, ' . htmlspecialchars(Session::get('full_name')) . '</h1>';
echo '<p>Rol: ' . htmlspecialchars(Session::get('role')) . '</p>';
echo '<a href="/inventory-system/public/logout.php">Cerrar sesión</a>';