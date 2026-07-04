<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= isset($category['id']) ? 'Editar' : 'Nueva' ?> categoría</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/app.css">
</head>
<body>
    <?php require __DIR__ . '/../layout/nav.php'; ?>

    <div class="page-container">
        <h2><?= isset($category['id']) ? 'Editar categoría' : 'Nueva categoría' ?></h2>

        <div class="form-card">
            <?php if (!empty($errors)): ?>
                <?php foreach ($errors as $error): ?>
                    <div class="alert-error"><?= htmlspecialchars($error) ?></div>
                <?php endforeach; ?>
            <?php endif; ?>

            <form method="POST" action="<?= BASE_URL ?>/public/categories.php?action=<?= isset($category['id']) ? 'edit&id=' . $category['id'] : 'create' ?>">
                <label for="name">Nombre</label>
                <input type="text" id="name" name="name" value="<?= htmlspecialchars($category['name'] ?? '') ?>" required autofocus>

                <label for="description">Descripción (opcional)</label>
                <textarea id="description" name="description" rows="3"><?= htmlspecialchars($category['description'] ?? '') ?></textarea>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <a href="<?= BASE_URL ?>/public/categories.php" class="btn btn-secondary">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>