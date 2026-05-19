<footer>
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4">
                <h5><?= htmlspecialchars($settings['site_title'] ?? 'NovaDeri') ?></h5>
                <p style="color: var(--text-muted); font-size: 0.9rem; line-height: 1.8;">
                    <?= htmlspecialchars($settings['site_desc'] ?? 'Premium kalite deri ürünlerinde uzmanlaşmış marka') ?>
                </p>
                <div class="social-links">
                    <a href="#" class="social-link"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-link"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="social-link"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="social-link"><i class="bi bi-pinterest"></i></a>
                </div>
            </div>
            <div class="col-md-2">
                <h5>Hızlı Linkler</h5>
                <div class="d-flex flex-column gap-2">
                    <a href="<?= $base_url ?>/index.php" style="font-size: 0.9rem;">Ana Sayfa</a>
                    <a href="<?= $base_url ?>/pages/shop.php" style="font-size: 0.9rem;">Koleksiyon</a>
                    <a href="<?= $base_url ?>/pages/cart.php" style="font-size: 0.9rem;">Sepet</a>
                </div>
            </div>
            <div class="col-md-3">
                <h5>Müşteri Hizmetleri</h5>
                <div class="d-flex flex-column gap-2">
                    <a href="#" style="font-size: 0.9rem;">Sıkça Sorulan Sorular</a>
                    <a href="#" style="font-size: 0.9rem;">Kargo ve Teslimat</a>
                    <a href="#" style="font-size: 0.9rem;">İade Politikası</a>
                    <a href="#" style="font-size: 0.9rem;">Gizlilik Politikası</a>
                </div>
            </div>
            <div class="col-md-3">
                <h5>İletişim</h5>
                <div class="d-flex flex-column gap-2" style="font-size: 0.9rem; color: var(--text-muted);">
                    <span><i class="bi bi-whatsapp" style="color: var(--gold);"></i> <?= htmlspecialchars($settings['whatsapp'] ?? '5513694241') ?></span>
                    <span><i class="bi bi-envelope" style="color: var(--gold);"></i> <?= htmlspecialchars($settings['admin_email'] ?? 'info@novaderi.com') ?></span>
                    <span><i class="bi bi-geo-alt" style="color: var(--gold);"></i> İstanbul, Türkiye</span>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <span>&copy; <?= date('Y') ?> <span class="gold"><?= htmlspecialchars($settings['site_title'] ?? 'NovaDeri') ?></span>. Tüm hakları saklıdır.</span>
            <span class="small"><?= htmlspecialchars($settings['site_desc'] ?? 'Premium Deri Ürünler') ?></span>
        </div>
    </div>
</footer>
