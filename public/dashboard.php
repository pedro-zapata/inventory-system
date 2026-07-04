<?php

require_once __DIR__ . '/../app/Core/bootstrap.php';

use App\Core\Session;

Session::requireAuth();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard — Sistema de Inventario</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/app.css">
</head>
<body>
    <?php require __DIR__ . '/../app/Views/layout/nav.php'; ?>
    <div class="page-container">
        <h2>Bienvenido, <?= htmlspecialchars(Session::get('full_name')) ?></h2>
        <p>Este dashboard será rediseñado con métricas en la Fase 4.</p>
    </div>
</body>
</html>