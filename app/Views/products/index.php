<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos — Sistema de Inventario</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/app.css">
</head>
<body>
    <?php require __DIR__ . '/../layout/nav.php'; ?>

    <div class="page-container">
        <div class="page-header">
            <h2>Productos</h2>
            <a href="<?= BASE_URL ?>/public/products.php?action=create" class="btn btn-primary">+ Nuevo producto</a>
        </div>

        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div class="alert-error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>

        <?php if (empty($products)): ?>
            <div class="empty-state">Aún no hay productos registrados.</div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= htmlspecialchars($product['sku']) ?></td>
                    <td><?= htmlspecialchars($product['name']) ?></td>
                    <td><?= htmlspecialchars($product['category_name']) ?></td>
                    <td>$<?= number_format($product['unit_price'], 2) ?></td>
                    <td>
                        <?= (int) $product['stock_quantity'] ?>
                        <?php if ($product['stock_quantity'] <= $product['minimum_stock']): ?>
                            <span title="Stock bajo" style="color:#dc2626;">⚠️</span>
                        <?php endif; ?>
                    </td>
                    <td class="actions-cell">
                        <a href="<?= BASE_URL ?>/public/products.php?action=edit&id=<?= $product['id'] ?>" class="edit-link">Editar</a>
                        <a href="<?= BASE_URL ?>/public/products.php?action=delete&id=<?= $product['id'] ?>"
                           class="delete-link"
                           onclick="return confirm('¿Eliminar este producto?');">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</body>
</html>