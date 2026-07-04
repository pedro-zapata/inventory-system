<?php

require_once __DIR__ . '/../app/Core/bootstrap.php';

use App\Core\Session;

if (!Session::isAuthenticated()) {
    header('Location: ' . BASE_URL . '/public/index.php');
    exit;
}

echo '<h1>Bienvenido, ' . htmlspecialchars(Session::get('full_name')) . '</h1>';
echo '<p>Rol: ' . htmlspecialchars(Session::get('role')) . '</p>';
echo '<a href="' . BASE_URL . '/public/logout.php">Cerrar sesión</a>';