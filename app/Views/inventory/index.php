<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Movimientos de Inventario</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/app.css">
</head>
<body>
    <?php require __DIR__ . '/../layout/nav.php'; ?>

    <div class="page-container">
        <div class="page-header">
            <h2>Movimientos de Inventario</h2>
            <a href="<?= BASE_URL ?>/public/inventory.php?action=create" class="btn btn-primary">+ Registrar movimiento</a>
        </div>

        <?php if (empty($movements)): ?>
            <div class="empty-state">Aún no hay movimientos registrados.</div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Fecha</th>
                    <th>Producto</th>
                    <th>Tipo</th>
                    <th>Cantidad</th>
                    <th>Motivo</th>
                    <th>Usuario</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($movements as $movement): ?>
                <tr>
                    <td><?= htmlspecialchars($movement['created_at']) ?></td>
                    <td><?= htmlspecialchars($movement['product_name']) ?> (<?= htmlspecialchars($movement['sku']) ?>)</td>
                    <td>
                        <?php if ($movement['movement_type'] === 'IN'): ?>
                            <span style="color:#16a34a;">▲ Entrada</span>
                        <?php else: ?>
                            <span style="color:#dc2626;">▼ Salida</span>
                        <?php endif; ?>
                    </td>
                    <td><?= (int) $movement['quantity'] ?></td>
                    <td><?= htmlspecialchars($movement['reason'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($movement['user_name']) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</body>
</html>