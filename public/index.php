<?php

require_once __DIR__ . '/../app/Core/bootstrap.php';

use App\Controllers\AuthController;
use App\Core\Session;

if (Session::isAuthenticated()) {
    header('Location: ' . BASE_URL . '/public/dashboard.php');
    exit;
}

(new AuthController())->showLoginForm();