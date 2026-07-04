<nav class="main-nav">
    <div class="nav-brand">📦 Inventario</div>
    <ul class="nav-links">
        <li><a href="<?= BASE_URL ?>/public/dashboard.php">Dashboard</a></li>
        <li><a href="<?= BASE_URL ?>/public/categories.php">Categorías</a></li>
        <li><a href="<?= BASE_URL ?>/public/products.php">Productos</a></li>
        <li><a href="<?= BASE_URL ?>/public/inventory.php">Movimientos</a></li>
    </ul>
    <div class="nav-user">
        <span><?= htmlspecialchars(\App\Core\Session::get('full_name')) ?> (<?= htmlspecialchars(\App\Core\Session::get('role')) ?>)</span>
        <a href="<?= BASE_URL ?>/public/logout.php" class="logout-link">Cerrar sesión</a>
    </div>
</nav>