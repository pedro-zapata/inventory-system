<?php
/** @var array $products */
/** @var array $errors */
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar movimiento</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/app.css">
</head>
<body>
    <?php require __DIR__ . '/../layout/nav.php'; ?>

    <div class="page-container">
        <h2>Registrar movimiento de inventario</h2>

        <div class="form-card">
            <?php if (!empty($errors)): ?>
                <?php foreach ($errors as $error): ?>
                    <div class="alert-error"><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>/public/inventory.php?action=create">
                <label for="product_id">Producto</label>
                <select id="product_id" name="product_id" required>
                    <option value="">-- Selecciona un producto --</option>
                    <?php foreach ($products as $product): ?>
                        <option value="<?= $product['id'] ?>">
                            <?= htmlspecialchars($product['name']) ?> (<?= htmlspecialchars($product['sku']) ?>) — Stock actual: <?= (int) $product['stock_quantity'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="movement_type">Tipo de movimiento</label>
                <select id="movement_type" name="movement_type" required>
                    <option value="">-- Selecciona --</option>
                    <option value="IN">Entrada</option>
                    <option value="OUT">Salida</option>
                </select>

                <label for="quantity">Cantidad</label>
                <input type="number" id="quantity" name="quantity" min="1" required>

                <label for="reason">Motivo (opcional)</label>
                <input type="text" id="reason" name="reason" placeholder="Ej. Compra a proveedor, venta, merma...">

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Registrar</button>
                    <a href="<?= BASE_URL ?>/public/inventory.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>