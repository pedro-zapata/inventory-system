<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión — Sistema de Inventario</title>
    <link rel="stylesheet" href="/inventory-system/public/assets/css/auth.css">
</head>
<body>
    <div class="login-container">
        <h1>Sistema de Inventario</h1>
        <p class="subtitle">Inicia sesión para continuar</p>

        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="/inventory-system/public/login.php" method="POST" class="login-form">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" required autofocus>

            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Ingresar</button>
        </form>
    </div>
</body>
</html>