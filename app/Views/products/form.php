<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= isset($product['id']) ? 'Editar' : 'Nuevo' ?> producto</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/app.css">
</head>
<body>
    <?php require __DIR__ . '/../layout/nav.php'; ?>

    <div class="page-container">
        <h2><?= isset($product['id']) ? 'Editar producto' : 'Nuevo producto' ?></h2>

        <div class="form-card">
            <?php if (!empty($errors)): ?>
                <?php foreach ($errors as $error): ?>
                    <div class="alert-error"><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>/public/products.php?action=<?= isset($product['id']) ? 'edit&id=' . $product['id'] : 'create' ?>">
                <label for="sku">SKU</label>
                <input type="text" id="sku" name="sku" value="<?= htmlspecialchars($product['sku'] ?? '') ?>" required autofocus>

                <label for="name">Nombre</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($product['name'] ?? '') ?>" required>

                <label for="description">Descripción (opcional)</label>
                <textarea id="description" name="description" rows="2"><?= htmlspecialchars($product['description'] ?? '') ?></textarea>

                <label for="category_id">Categoría</label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Selecciona una categoría --</option>
                    <?php foreach ($categories as $category): ?>
                        <option value="<?= $category['id'] ?>"
                            <?= (isset($product['category_id']) && $product['category_id'] == $category['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($category['name']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>

                <label for="unit_price">Precio unitario</label>
                <input type="number" id="unit_price" name="unit_price" step="0.01" min="0"
                       value="<?= htmlspecialchars($product['unit_price'] ?? '0') ?>" required>

                <label for="minimum_stock">Stock mínimo</label>
                <input type="number" id="minimum_stock" name="minimum_stock" min="0"
                       value="<?= htmlspecialchars($product['minimum_stock'] ?? '5') ?>" required>

                <?php if (!isset($product['id'])): ?>
                    <p style="font-size:0.8rem; color:#6b7280; margin-top:0.8rem;">
                        📌 El stock inicial se registrará como 0. Usa el módulo de Entradas para ingresar existencias.
                    </p>
                <?php endif; ?>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <a href="<?= BASE_URL ?>/public/products.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>