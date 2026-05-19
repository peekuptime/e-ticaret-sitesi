<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="<?= $base_url ?>/index.php">Nova<span>Deri</span></a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Menü">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/index.php">Ana Sayfa</a></li>
                <li class="nav-item"><a class="nav-link" href="<?= $base_url ?>/pages/shop.php">Koleksiyon</a></li>
            </ul>
            <ul class="navbar-nav align-items-center">
                <li class="nav-item">
                    <a class="nav-link position-relative d-flex align-items-center gap-1" href="<?= $base_url ?>/pages/cart.php">
                        <i class="bi bi-bag" style="font-size: 1.2rem;"></i>
                        <span class="badge cart-badge position-absolute top-0 start-100 translate-middle" id="cartCount">0</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>
