<div class="admin-sidebar p-3">
    <div class="text-center mb-4">
        <h4 style="color: var(--gold);"><?= htmlspecialchars(settings_get('site_title') ?? 'Nova') ?><span style="color: var(--text-light);">Deri</span></h4>
        <small class="text-muted">Yönetici Paneli</small>
    </div>
    <hr style="border-color: var(--border);">
    <nav class="nav flex-column">
        <a class="nav-link" href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a class="nav-link" href="categories.php"><i class="bi bi-tags"></i> Kategoriler</a>
        <a class="nav-link" href="products.php"><i class="bi bi-box"></i> Ürünler</a>
        <a class="nav-link" href="orders.php"><i class="bi bi-truck"></i> Siparişler</a>
        <a class="nav-link" href="settings.php"><i class="bi bi-gear"></i> Ayarlar</a>
        <hr style="border-color: var(--border);">
        <a class="nav-link" href="logout.php" style="color: var(--danger);"><i class="bi bi-box-arrow-right"></i> Çıkış</a>
    </nav>
</div>
