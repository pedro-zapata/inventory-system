<?php

require_once __DIR__ . '/../app/Core/bootstrap.php';

use App\Core\Session;
use App\Controllers\InventoryController;

Session::requireAuth();

$controller = new InventoryController();
$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'create':
        $_SERVER['REQUEST_METHOD'] === 'POST'
            ? $controller->store()
            : $controller->create();
        break;

    default:
        $controller->index();
}