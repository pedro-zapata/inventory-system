<?php

require_once __DIR__ . '/../app/Core/bootstrap.php';

use App\Core\Session;
use App\Controllers\ProductController;

Session::requireAuth();

$controller = new ProductController();
$action = $_GET['action'] ?? 'index';
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;

switch ($action) {
    case 'create':
        $_SERVER['REQUEST_METHOD'] === 'POST'
            ? $controller->store()
            : $controller->create();
        break;

    case 'edit':
        $_SERVER['REQUEST_METHOD'] === 'POST'
            ? $controller->update($id)
            : $controller->edit($id);
        break;

    case 'delete':
        $controller->destroy($id);
        break;

    default:
        $controller->index();
}