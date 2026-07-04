<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Controllers\AuthController;
use App\Core\Session;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

Session::start();

$controller = new AuthController();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $controller->login();
} else {
    header('Location: /inventory-system/public/index.php');
    exit;
}