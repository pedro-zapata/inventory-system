<?php

require_once __DIR__ . '/../app/Core/bootstrap.php';

use App\Controllers\AuthController;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    (new AuthController())->login();
} else {
    header('Location: ' . BASE_URL . '/public/index.php');
    exit;
}