<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$settings = settings_get();
$base_url = '..';
$token = csrf_token();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ödeme &ndash; <?= htmlspecialchars($settings['site_title'] ?? 'NovaDeri') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= $base_url ?>/assets/css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="page-header">
    <div class="container">
        <h2>Siparişi Tamamla</h2>
    </div>
</div>

<section class="pb-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card p-4">
                    <h5 class="card-title mb-4" style="font-family: var(--font-serif);">Teslimat Bilgileri</h5>
                    <form id="checkoutForm">
                        <input type="hidden" name="csrf_token" value="<?= xss_clean($token) ?>">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label">Ad Soyad</label>
                                <input type="text" class="form-control" name="name" required placeholder="Adınız ve soyadınız">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Telefon</label>
                                <input type="tel" class="form-control" name="phone" required placeholder="05XX XXX XX XX">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">E-posta (Opsiyonel)</label>
                                <input type="email" class="form-control" name="email" placeholder="ornek@email.com">
                            </div>
                            <div class="col-12">
                                <label class="form-label">Teslimat Adresi</label>
                                <textarea class="form-control" name="address" rows="3" required placeholder="Adresinizi giriniz..."></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label">Sipariş Notu (Opsiyonel)</label>
                                <textarea class="form-control" name="note" rows="2" placeholder="İsteğe bağlı notunuz..."></textarea>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-gold w-100 mt-4">
                            <i class="bi bi-check-circle"></i> Siparişi Onayla
                        </button>
                    </form>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card p-4">
                    <h5 class="card-title mb-3" style="font-family: var(--font-serif);">Sipariş Özeti</h5>
                    <div id="orderSummary"></div>
                    <hr style="border-color: var(--border);">
                    <div class="d-flex justify-content-between align-items-center">
                        <span style="color: var(--gold); font-weight: 600; font-size: 1.1rem;">Toplam:</span>
                        <span class="price" id="checkoutTotal" style="font-size: 1.5rem;"><?= xss_clean($settings['currency'] ?? '₺') ?>0,00</span>
                    </div>
                </div>
                <div id="orderResult" class="mt-3"></div>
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
