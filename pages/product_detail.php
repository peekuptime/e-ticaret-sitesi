<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$products = json_read('products.json');
$categories = json_read('categories.json');
$product = null;

foreach ($products as $p) {
    if ($p['id'] === $id) {
        $product = $p;
        break;
    }
}

if (!$product) {
    header('HTTP/1.0 404 Not Found');
    echo '<!DOCTYPE html><html lang="tr"><head><meta charset="UTF-8"><title>Ürün Bulunamadı</title>';
    echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">';
    echo '<link rel="stylesheet" href="../assets/css/style.css"></head><body>';
    echo '<div class="container text-center py-5"><h2 style="color: var(--gold);">Ürün Bulunamadı</h2>';
    echo '<p class="text-muted">Aradığınız ürün mevcut değil.</p>';
    echo '<a href="shop.php" class="btn btn-gold mt-3">Mağazaya Dön</a></div></body></html>';
    exit;
}

$settings = settings_get();
$base_url = '..';
$hasVariants = !empty($product['has_colors']) || !empty($product['has_sizes']);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($product['name']) ?> &ndash; <?= htmlspecialchars($settings['site_title'] ?? 'NovaDeri') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= $base_url ?>/assets/css/style.css">
</head>
<body>

<?php include 'header.php'; ?>

<section class="py-5">
    <div class="container">
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb" style="background: none; padding: 0; margin: 0;">
                <li class="breadcrumb-item"><a href="<?= $base_url ?>/index.php">Ana Sayfa</a></li>
                <li class="breadcrumb-item"><a href="<?= $base_url ?>/pages/shop.php">Koleksiyon</a></li>
                <li class="breadcrumb-item active" style="color: var(--gold);" aria-current="page"><?= htmlspecialchars($product['name']) ?></li>
            </ol>
        </nav>

        <div class="row g-5">
            <div class="col-lg-6">
                <div class="position-relative">
                    <img src="<?= $base_url ?>/<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="img-fluid rounded" style="width: 100%; height: 500px; object-fit: cover; border-radius: 16px; border: 1px solid var(--border);">
                </div>
            </div>

            <div class="col-lg-6">
                <div class="product-detail-info">
                    <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
                        <div class="section-tag" style="display: inline-block;">✦ <?= htmlspecialchars($settings['site_title'] ?? 'NovaDeri') ?></div>
                        <?php
                        $catName = '';
                        foreach ($categories as $cat) {
                            if ($cat['id'] === ($product['category_id'] ?? 0)) {
                                $catName = $cat['name'];
                                break;
                            }
                        }
                        if ($catName): ?>
                            <a href="shop.php?cat=<?= $product['category_id'] ?>" class="section-tag" style="display: inline-block; background: rgba(201,169,78,0.15);"><?= htmlspecialchars($catName) ?></a>
                        <?php endif; ?>
                    </div>
                    <h1 style="font-family: var(--font-serif); color: var(--text-light); font-size: 2.2rem; font-weight: 700; margin-bottom: 16px;">
                        <?= htmlspecialchars($product['name']) ?>
                    </h1>

                    <div class="mb-4">
                        <span class="price" style="font-size: 2rem;"><?= htmlspecialchars($settings['currency'] ?? '₺') ?><?= number_format($product['price'], 2, ',', '.') ?></span>
                    </div>

                    <p style="color: var(--text-muted); font-size: 1rem; line-height: 1.8; margin-bottom: 30px;">
                        <?= nl2br(htmlspecialchars($product['description'])) ?>
                    </p>

                    <hr style="border-color: var(--border); margin-bottom: 24px;">

                    <?php if (!empty($product['has_colors']) && !empty($product['colors'])): ?>
                        <div class="mb-4">
                            <label class="form-label" style="color: var(--text-muted); font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;">Renk Seçin</label>
                            <div class="d-flex flex-wrap gap-2" id="detailColors">
                                <?php foreach ($product['colors'] as $i => $c): ?>
                                    <div class="color-option <?= $i === 0 ? 'active' : '' ?>" 
                                         data-color-name="<?= htmlspecialchars($c['name']) ?>" 
                                         style="background: <?= htmlspecialchars($c['hex']) ?>; width: 40px; height: 40px;" 
                                         onclick="selectDetailColor(this, '<?= htmlspecialchars($c['name']) ?>')"
                                         title="<?= htmlspecialchars($c['name']) ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <small class="text-muted" id="detailSelectedColor" style="display: block; margin-top: 6px;">
                                Seçilen: <strong><?= htmlspecialchars($product['colors'][0]['name']) ?></strong>
                            </small>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($product['has_sizes']) && !empty($product['sizes'])): ?>
                        <div class="mb-4">
                            <label class="form-label" style="color: var(--text-muted); font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;">Beden Seçin</label>
                            <div class="d-flex flex-wrap gap-2" id="detailSizes">
                                <?php foreach ($product['sizes'] as $i => $s): ?>
                                    <button class="btn size-option <?= $i === 0 ? 'active' : '' ?>" 
                                            onclick="selectDetailSize(this, '<?= htmlspecialchars($s) ?>')">
                                        <?= htmlspecialchars($s) ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                            <small class="text-muted" id="detailSelectedSize" style="display: block; margin-top: 6px;">
                                Seçilen: <strong><?= htmlspecialchars($product['sizes'][0]) ?></strong>
                            </small>
                        </div>
                    <?php endif; ?>

                    <div class="mb-4">
                        <label class="form-label" style="color: var(--text-muted); font-weight: 600; font-size: 0.9rem; text-transform: uppercase; letter-spacing: 1px;">Adet</label>
                        <div class="input-group" style="max-width: 140px;">
                            <button class="btn btn-outline-gold" type="button" onclick="detailQty(-1)">−</button>
                            <input type="text" class="form-control text-center" id="detailQty" value="1" readonly style="font-weight: 700; font-size: 1.1rem;">
                            <button class="btn btn-outline-gold" type="button" onclick="detailQty(1)">+</button>
                        </div>
                    </div>

                    <div class="d-flex gap-3 flex-wrap">
                        <button class="btn btn-gold btn-lg flex-grow-1" id="detailAddToCart" 
                            data-id="<?= $product['id'] ?>"
                            data-name="<?= htmlspecialchars($product['name']) ?>"
                            data-price="<?= $product['price'] ?>"
                            data-image="<?= htmlspecialchars($product['image']) ?>"
                            data-has-variants="<?= $hasVariants ? '1' : '0' ?>">
                            <i class="bi bi-bag-plus"></i> Sepete Ekle
                        </button>
                    </div>

                    <div class="mt-4 pt-3" style="border-top: 1px solid var(--border);">
                        <div class="d-flex align-items-center gap-3 text-muted small">
                            <span><i class="bi bi-truck" style="color: var(--gold);"></i> 24 saatte kargo</span>
                            <span><i class="bi bi-arrow-repeat" style="color: var(--gold);"></i> 14 gün iade</span>
                            <span><i class="bi bi-shield-check" style="color: var(--gold);"></i> Kaliteli malzeme</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>

<a href="https://wa.me/<?= htmlspecialchars($settings['whatsapp'] ?? '5513694241') ?>?text=Merhaba%20NovaDeri%20%C3%BCr%C3%BCnleri%20i%C3%A7in%20yaz%C4%B1yorum" class="whatsapp-btn" target="_blank" rel="noopener noreferrer">
    <i class="bi bi-whatsapp"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base_url ?>/assets/js/main.js"></script>
</body>
</html>
