<?php
/** @var int $totalProducts */
/** @var int $totalCategories */
/** @var array $lowStockProducts */
/** @var int $movementsToday */
/** @var array $recentMovements */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard — Sistema de Inventario</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/app.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/dashboard.css">
</head>
<body>
    <?php require __DIR__ . '/../layout/nav.php'; ?>

    <div class="page-container">
        <h2>Dashboard</h2>
        <p class="dashboard-subtitle">Resumen general del inventario</p>

        <div class="stats-grid">
            <div class="stat-card">
                <span class="stat-value"><?= $totalProducts ?></span>
                <span class="stat-label">Productos totales</span>
            </div>
            <div class="stat-card">
                <span class="stat-value"><?= $totalCategories ?></span>
                <span class="stat-label">Categorías</span>
            </div>
            <div class="stat-card <?= count($lowStockProducts) > 0 ? 'stat-card-warning' : '' ?>">
                <span class="stat-value"><?= count($lowStockProducts) ?></span>
                <span class="stat-label">Productos con stock bajo</span>
            </div>
            <div class="stat-card">
                <span class="stat-value"><?= $movementsToday ?></span>
                <span class="stat-label">Movimientos hoy</span>
            </div>
        </div>

        <div class="dashboard-columns">
            <div class="dashboard-panel">
                <h3>⚠️ Productos con stock bajo</h3>
                <?php if (empty($lowStockProducts)): ?>
                    <p class="empty-state-small">Todo el inventario está en niveles saludables.</p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr><th>Producto</th><th>Categoría</th><th>Stock</th><th>Mínimo</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lowStockProducts as $product): ?>
                            <tr>
                                <td><?= htmlspecialchars($product['name']) ?></td>
                                <td><?= htmlspecialchars($product['category_name']) ?></td>
                                <td style="color:#dc2626; font-weight:600;"><?= (int) $product['stock_quantity'] ?></td>
                                <td><?= (int) $product['minimum_stock'] ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

            <div class="dashboard-panel">
                <h3>🕒 Últimos movimientos</h3>
                <?php if (empty($recentMovements)): ?>
                    <p class="empty-state-small">Aún no hay movimientos registrados.</p>
                <?php else: ?>
                    <ul class="recent-movements-list">
                        <?php foreach ($recentMovements as $movement): ?>
                        <li>
                            <?php if ($movement['movement_type'] === 'IN'): ?>
                                <span style="color:#16a34a;">▲</span>
                            <?php else: ?>
                                <span style="color:#dc2626;">▼</span>
                            <?php endif; ?>
                            <strong><?= htmlspecialchars($movement['product_name']) ?></strong>
                            (<?= (int) $movement['quantity'] ?>) —
                            <span class="movement-meta"><?= htmlspecialchars($movement['user_name']) ?>, <?= htmlspecialchars($movement['created_at']) ?></span>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="<?= BASE_URL ?>/public/inventory.php" class="btn btn-secondary" style="margin-top:1rem;">Ver historial completo</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>