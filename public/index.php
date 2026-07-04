<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Controllers\AuthController;
use App\Core\Session;

$dotenv = Dotenv::createImmutable(__DIR__ . '/..');
$dotenv->load();

Session::start();

if (Session::isAuthenticated()) {
    header('Location: /inventory-system/public/dashboard.php');
    exit;
}

(new AuthController())->showLoginForm();