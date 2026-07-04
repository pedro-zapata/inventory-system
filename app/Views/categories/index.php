<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Categorías — Sistema de Inventario</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/assets/css/app.css">
</head>
<body>
    <?php require __DIR__ . '/../layout/nav.php'; ?>

    <div class="page-container">
        <div class="page-header">
            <h2>Categorías</h2>
            <a href="<?= BASE_URL ?>/public/categories.php?action=create" class="btn btn-primary">+ Nueva categoría</a>
        </div>

        <?php if (!empty($_SESSION['flash_error'])): ?>
            <div class="alert-error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
            <?php unset($_SESSION['flash_error']); ?>
        <?php endif; ?>

        <?php if (empty($categories)): ?>
            <div class="empty-state">Aún no hay categorías registradas.</div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Creada</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= htmlspecialchars($category['name']) ?></td>
                    <td><?= htmlspecialchars($category['description'] ?? '—') ?></td>
                    <td><?= htmlspecialchars($category['created_at']) ?></td>
                    <td class="actions-cell">
                        <a href="<?= BASE_URL ?>/public/categories.php?action=edit&id=<?= $category['id'] ?>" class="edit-link">Editar</a>
                        <a href="<?= BASE_URL ?>/public/categories.php?action=delete&id=<?= $category['id'] ?>"
                           class="delete-link"
                           onclick="return confirm('¿Eliminar esta categoría?');">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</body>
</html>