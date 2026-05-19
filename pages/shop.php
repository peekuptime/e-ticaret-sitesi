<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$products = json_read('products.json');
$categories = json_read('categories.json');
$settings = settings_get();
$base_url = '..';

$selectedCatId = isset($_GET['cat']) ? intval($_GET['cat']) : 0;

if ($selectedCatId > 0) {
    $products = array_filter($products, function($p) use ($selectedCatId) {
        return ($p['category_id'] ?? 0) === $selectedCatId;
    });
}

usort($categories, function($a, $b) {
    return ($a['sort_order'] ?? 0) - ($b['sort_order'] ?? 0);
});
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koleksiyon &ndash; <?= htmlspecialchars($settings['site_title'] ?? 'NovaDeri') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= $base_url ?>/assets/css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<div class="page-header">
    <div class="container">
        <h2>Tüm Ürünler</h2>
    </div>
</div>

<section class="pb-5">
    <div class="container">
        <div class="row">
            <?php if (!empty($categories)): ?>
            <div class="col-lg-3 mb-4">
                <div class="card p-3">
                    <h6 style="color: var(--gold); font-weight: 600; margin-bottom: 16px; text-transform: uppercase; letter-spacing: 1px; font-size: 0.85rem;">
                        <i class="bi bi-funnel"></i> Kategoriler
                    </h6>
                    <div class="d-flex flex-column gap-1">
                        <a href="shop.php" class="btn btn-sm <?= $selectedCatId === 0 ? 'btn-gold' : 'btn-outline-gold' ?>" style="text-align: left; justify-content: flex-start;">
                            <i class="bi bi-grid"></i> Tümü
                        </a>
                        <?php foreach ($categories as $cat): ?>
                            <a href="shop.php?cat=<?= $cat['id'] ?>" class="btn btn-sm <?= $selectedCatId === $cat['id'] ? 'btn-gold' : 'btn-outline-gold' ?>" style="text-align: left; justify-content: flex-start;">
                                <?php if (!empty($cat['image'])): ?>
                                    <img src="<?= $base_url ?>/<?= htmlspecialchars($cat['image']) ?>" style="width: 22px; height: 22px; object-fit: cover; border-radius: 4px; margin-right: 6px;">
                                <?php else: ?>
                                    <i class="bi bi-tag"></i>
                                <?php endif; ?>
                                <?= htmlspecialchars($cat['name']) ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-9">
            <?php else: ?>
            <div class="col-12">
            <?php endif; ?>

                <?php if (empty($products)): ?>
                    <div class="text-center py-5" style="padding: 80px 0;">
                        <i class="bi bi-box-seam" style="font-size: 4rem; color: var(--text-muted); opacity: 0.5;"></i>
                        <p class="text-muted mt-3" style="font-size: 1.1rem;">
                            <?= $selectedCatId > 0 ? 'Bu kategoride henüz ürün bulunmamaktadır.' : 'Henüz ürün bulunmamaktadır.' ?>
                        </p>
                        <a href="<?= $base_url ?>/index.php" class="btn btn-gold mt-2">Ana Sayfaya Dön</a>
                    </div>
                <?php else: ?>
                    <div class="shop-controls">
                        <p><i class="bi bi-grid"></i> <?= count($products) ?> ürün bulundu</p>
                    </div>
                    <div class="row g-4">
                        <?php foreach ($products as $product):
                            $hasVariants = !empty($product['has_colors']) || !empty($product['has_sizes']);
                            $detailUrl = $base_url . '/pages/product_detail.php?id=' . $product['id'];
                        ?>
                            <div class="col-md-6 col-lg-4">
                                <div class="card h-100 product-card" onclick="window.location='<?= $detailUrl ?>'">
                                    <img src="<?= $base_url ?>/<?= xss_clean($product['image']) ?>" class="card-img-top" alt="<?= xss_clean($product['name']) ?>" loading="lazy">
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title"><?= xss_clean($product['name']) ?></h5>
                                        <p class="card-text flex-grow-1"><?= xss_clean($product['description']) ?></p>
                                        <?php if ($hasVariants): ?>
                                            <div class="mb-2">
                                                <?php if (!empty($product['colors'])): ?>
                                                    <div class="d-flex gap-1 mb-1">
                                                        <?php foreach (array_slice($product['colors'], 0, 4) as $c): ?>
                                                            <span style="display: inline-block; width: 14px; height: 14px; border-radius: 50%; background: <?= htmlspecialchars($c['hex']) ?>; border: 1px solid var(--border);"></span>
                                                        <?php endforeach; ?>
                                                        <?php if (count($product['colors']) > 4): ?><small class="text-muted">+<?= count($product['colors']) - 4 ?></small><?php endif; ?>
                                                    </div>
                                                <?php endif; ?>
                                                <?php if (!empty($product['sizes'])): ?>
                                                    <small class="text-muted">Beden: <?= htmlspecialchars(implode(', ', $product['sizes'])) ?></small>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="d-flex justify-content-between align-items-center mt-2 pt-3" style="border-top: 1px solid var(--border);">
                                            <span class="price"><?= xss_clean($settings['currency'] ?? '₺') ?><?= xss_clean(number_format($product['price'], 2, ',', '.')) ?></span>
                                            <button class="btn btn-outline-gold btn-sm add-to-cart" 
                                                data-id="<?= xss_clean($product['id']) ?>" 
                                                data-name="<?= xss_clean($product['name']) ?>" 
                                                data-price="<?= xss_clean($product['price']) ?>" 
                                                data-image="<?= xss_clean($product['image']) ?>"
                                                data-has-variants="<?= $hasVariants ? '1' : '0' ?>"
                                                data-detail-url="<?= $detailUrl ?>">
                                                <i class="bi bi-bag-plus"></i> Ekle
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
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
