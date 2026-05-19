<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$settings = settings_get();
$base_url = '..';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sepetim &ndash; <?= htmlspecialchars($settings['site_title'] ?? 'NovaDeri') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= $base_url ?>/assets/css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="page-header">
    <div class="container">
        <h2>Sepetim</h2>
    </div>
</div>

<section class="pb-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div id="cartItems" class="row g-3"></div>
                <div id="emptyCart" class="text-center py-5 d-none">
                    <i class="bi bi-bag-x" style="font-size: 4rem; color: var(--text-muted); opacity: 0.5;"></i>
                    <p class="text-muted mt-3" style="font-size: 1.1rem;">Sepetiniz boş.</p>
                    <a href="<?= $base_url ?>/pages/shop.php" class="btn btn-gold"><i class="bi bi-bag"></i> Alışverişe Başla</a>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card p-4">
                    <h5 class="card-title mb-3" style="font-family: var(--font-serif);">Sipariş Özeti</h5>
                    <div class="d-flex justify-content-between mb-2">
                        <span style="color: var(--text-muted);">Toplam Ürün:</span>
                        <span id="totalItems" style="color: var(--text-light); font-weight: 600;">0</span>
                    </div>
                    <hr style="border-color: var(--border);">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span style="color: var(--gold); font-weight: 600; font-size: 1.1rem;">Toplam Tutar:</span>
                        <span class="price" id="totalPrice" style="font-size: 1.5rem;"><?= xss_clean($settings['currency'] ?? '₺') ?>0,00</span>
                    </div>
                    <a href="<?= $base_url ?>/pages/checkout.php" class="btn btn-gold w-100">
                        <i class="bi bi-credit-card"></i> Siparişi Tamamla
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

<a href="https://wa.me/<?= xss_clean($settings['whatsapp'] ?? '5513694241') ?>?text=Merhaba%20NovaDeri%20%C3%BCr%C3%BCnleri%20i%C3%A7in%20yaz%C4%B1yorum" class="whatsapp-btn" target="_blank" rel="noopener noreferrer">
    <i class="bi bi-whatsapp"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base_url ?>/assets/js/main.js"></script>
</body>
</html>
