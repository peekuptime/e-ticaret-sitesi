<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$products = json_read('products.json');
$categories = json_read('categories.json');
$settings = settings_get();
$base_url = '.';

$siteTitle = $settings['site_title'] ?? 'NovaDeri';
$siteDesc = $settings['site_desc'] ?? 'Premium Deri Ürünler';
$heroTitle = $settings['hero_title'] ?? 'Zamansız';
$heroSubtitle = $settings['hero_subtitle'] ?? 'Premium kalite deri ürünleri';
$heroImage = $settings['hero_image'] ?? '';

$featured = array_slice($products, 0, 4);
$totalProducts = count($products);
$totalOrders = count(json_read('orders.json'));
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($siteTitle) ?> &ndash; <?= htmlspecialchars($siteDesc) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= $base_url ?>/assets/css/style.css">
</head>
<body>

<?php include 'pages/header.php'; ?>

<section class="hero-section"<?= $heroImage ? ' style="background: linear-gradient(135deg, rgba(13,10,8,0.85) 0%, rgba(26,18,14,0.7) 100%), url(' . $base_url . '/' . htmlspecialchars($heroImage) . ') center/cover no-repeat fixed;"' : '' ?>>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="hero-content">
                    <div class="hero-badge">✦ Premium El İşçiliği</div>
                    <h1>
                        <?= nl2br(htmlspecialchars($heroTitle)) ?><br>
                        <span class="gold">Derinin</span><br>
                        Sanatı
                    </h1>
                    <p class="hero-sub">
                        <?= htmlspecialchars($heroSubtitle) ?>
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="<?= $base_url ?>/pages/shop.php" class="btn btn-gold btn-lg">
                            <i class="bi bi-bag"></i> Alışverişe Başla
                        </a>
                        <a href="#collections" class="btn btn-outline-gold btn-lg">
                            Koleksiyonları Keşfet
                        </a>
                    </div>
                    <div class="hero-stats">
                        <div class="hero-stat">
                            <h3><?= $totalProducts ? $totalProducts : '0' ?>&#43;</h3>
                            <p>Ürün</p>
                        </div>
                        <div class="hero-stat">
                            <h3><?= $totalOrders ? $totalOrders : '0' ?>&#43;</h3>
                            <p>Mutlu Müşteri</p>
                        </div>
                        <div class="hero-stat">
                            <h3>%100</h3>
                            <p>El İşçiliği</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 d-none d-lg-flex">
                <div class="hero-image w-100">
                    <?php if ($heroImage): ?>
                        <img src="<?= $base_url ?>/<?= htmlspecialchars($heroImage) ?>" alt="<?= htmlspecialchars($siteTitle) ?>" style="width: 100%; height: 500px; object-fit: cover; border-radius: 20px; border: 1px solid var(--border); box-shadow: 0 20px 60px rgba(0,0,0,0.5);">
                    <?php else: ?>
                    <div class="hero-image-placeholder">
                        <i class="bi bi-gem"></i>
                        <p><?= htmlspecialchars($heroSubtitle) ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($categories)): ?>
<section class="section section-card" id="categories">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">✦ Kategoriler</div>
            <h2 class="section-title">Koleksiyona <span class="gold">Göz At</span></h2>
            <p class="section-desc">Kategorilere göre ürünleri keşfedin.</p>
        </div>
        <div class="row g-3">
            <?php foreach ($categories as $cat): ?>
                <div class="col-md-4 col-lg-3">
                    <a href="pages/shop.php?cat=<?= $cat['id'] ?>" class="text-decoration-none">
                        <div class="card h-100 text-center p-4" style="cursor: pointer;">
                            <?php if (!empty($cat['image'])): ?>
                                <img src="<?= $base_url ?>/<?= htmlspecialchars($cat['image']) ?>" alt="<?= htmlspecialchars($cat['name']) ?>" style="width: 100%; height: 160px; object-fit: cover; border-radius: 10px; margin-bottom: 12px;">
                            <?php else: ?>
                                <div style="width: 100%; height: 160px; background: var(--bg-light); border-radius: 10px; margin-bottom: 12px; display: flex; align-items: center; justify-content: center;">
                                    <i class="bi bi-tags" style="font-size: 3rem; color: var(--gold); opacity: 0.5;"></i>
                                </div>
                            <?php endif; ?>
                            <h5 style="font-family: var(--font-serif); color: var(--gold); margin-bottom: 4px;"><?= htmlspecialchars($cat['name']) ?></h5>
                            <?php if (!empty($cat['description'])): ?>
                                <p class="text-muted small mb-0"><?= htmlspecialchars($cat['description']) ?></p>
                            <?php endif; ?>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php if (!empty($featured)): ?>
<section class="section section-dark" id="featured">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">✦ Öne Çıkanlar</div>
            <h2 class="section-title">Yeni <span class="gold">Koleksiyon</span></h2>
            <p class="section-desc">En yeni tasarımlarımızı keşfedin, her ürün özenle seçilmiş derilerden üretilmiştir.</p>
        </div>
        <div class="row g-4">
            <?php foreach ($featured as $product): 
                $hasVariants = !empty($product['has_colors']) || !empty($product['has_sizes']);
                $detailUrl = $base_url . '/pages/product_detail.php?id=' . $product['id'];
            ?>
                <div class="col-md-6 col-lg-3">
                    <div class="card h-100 product-card" onclick="window.location='<?= $detailUrl ?>'">
                        <img src="<?= $base_url ?>/<?= xss_clean($product['image']) ?>" class="card-img-top" alt="<?= xss_clean($product['name']) ?>" loading="lazy">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= xss_clean($product['name']) ?></h5>
                            <p class="card-text flex-grow-1"><?= xss_clean(mb_substr($product['description'], 0, 100)) ?>...</p>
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
        <div class="text-center mt-5">
            <a href="<?= $base_url ?>/pages/shop.php" class="btn btn-outline-gold">Tüm Koleksiyonu Gör <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section section-card" id="collections">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">✦ Koleksiyonlar</div>
            <h2 class="section-title">Kategorilere <span class="gold">Göz At</span></h2>
            <p class="section-desc">Her zevke ve ihtiyaca uygun özel tasarım koleksiyonlarımız.</p>
        </div>
        <div class="collection-grid">
            <div class="collection-card">
                <div class="collection-card-bg"></div>
                <div class="collection-card-overlay">
                    <div class="collection-icon"><i class="bi bi-bag"></i></div>
                    <h4>El Çantaları</h4>
                    <p>Şıklığı ve işlevselliği bir arada sunan özel tasarım çantalar.</p>
                </div>
            </div>
            <div class="collection-card">
                <div class="collection-card-bg"></div>
                <div class="collection-card-overlay">
                    <div class="collection-icon"><i class="bi bi-wallet2"></i></div>
                    <h4>Cüzdan & Kartlık</h4>
                    <p>Premium deriden üretilmiş şık ve kullanışlı aksesuarlar.</p>
                </div>
            </div>
            <div class="collection-card">
                <div class="collection-card-bg"></div>
                <div class="collection-card-overlay">
                    <div class="collection-icon"><i class="bi bi-clock"></i></div>
                    <h4>Saat Kordonu</h4>
                    <p>El işçiliği ile üretilmiş deri saat kordonları.</p>
                </div>
            </div>
            <div class="collection-card">
                <div class="collection-card-bg"></div>
                <div class="collection-card-overlay">
                    <div class="collection-icon"><i class="bi bi-box-seam"></i></div>
                    <h4>Aksesuarlar</h4>
                    <p>Anahtarlıktan kemere, her detayda kalite.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section section-dark">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">✦ Neden NovaDeri</div>
            <h2 class="section-title">Farkımızı <span class="gold">Hissedin</span></h2>
        </div>
        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-hand-index-thumb"></i></div>
                <h5>El İşçiliği</h5>
                <p>Her ürün, deneyimli ustalarımız tarafından titizlikle el işçiliği ile üretilir.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-shield-check"></i></div>
                <h5>Kalite Garantisi</h5>
                <p>En kaliteli İtalyan ve Türk derileri kullanılır, her ürün garanti kapsamındadır.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-truck"></i></div>
                <h5>Hızlı Kargo</h5>
                <p>24 saat içinde kargoya verilir, özenli paketleme ile güvenle teslim edilir.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-arrow-repeat"></i></div>
                <h5>Kolay İade</h5>
                <p>14 gün içinde koşulsuz iade imkanı, müşteri memnuniyeti önceliğimizdir.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-gem"></i></div>
                <h5>Özel Tasarım</h5>
                <p>Her sezon yenilenen koleksiyonlarla tarzınızı yansıtacak benzersiz parçalar.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon"><i class="bi bi-chat-dots"></i></div>
                <h5>7/24 Destek</h5>
                <p>WhatsApp üzerinden anında destek, tüm sorularınıza hızlı yanıt.</p>
            </div>
        </div>
    </div>
</section>

<?php if (!empty($featured)): ?>
<section class="section section-card">
    <div class="container">
        <div class="section-header">
            <div class="section-tag">✦ Müşteri Yorumları</div>
            <h2 class="section-title">Ne <span class="gold">Diyorlar</span></h2>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="testimonial-card h-100">
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">"Harika bir kalite! Sipariş ettiğim çanta tamamen el işçiliği gibi duruyor. Kesinlikle tavsiye ederim."</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">A</div>
                        <div>
                            <h6>Ayşe K.</h6>
                            <small>İstanbul</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card h-100">
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">"Ürün göründüğünden çok daha güzel. Deri kalitesi ve işçilik mükemmel. Tekrar sipariş vereceğim."</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">M</div>
                        <div>
                            <h6>Mehmet D.</h6>
                            <small>Ankara</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="testimonial-card h-100">
                    <div class="testimonial-stars">★★★★★</div>
                    <p class="testimonial-text">"Kargo çok hızlı geldi, paketleme harikaydı. Deri ürünlerde NovaDeri artık tek adresim."</p>
                    <div class="testimonial-author">
                        <div class="testimonial-avatar">E</div>
                        <div>
                            <h6>Elif Y.</h6>
                            <small>İzmir</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="cta-section">
    <div class="container">
        <div class="section-header mb-0">
            <div class="section-tag">✦ İletişim</div>
            <h2 class="section-title">Size Özel <span class="gold">Ürünler</span> İçin</h2>
            <p class="section-desc">Özel tasarım talepleriniz veya sorularınız için bize WhatsApp üzerinden ulaşın.</p>
            <a href="https://wa.me/<?= xss_clean($settings['whatsapp'] ?? '5513694241') ?>?text=Merhaba%20NovaDeri%20%C3%BCr%C3%BCnleri%20i%C3%A7in%20yaz%C4%B1yorum" class="btn btn-gold btn-lg mt-4" target="_blank" rel="noopener noreferrer">
                <i class="bi bi-whatsapp"></i> WhatsApp'tan Yazın
            </a>
        </div>
    </div>
</section>

<?php include 'pages/footer.php'; ?>

<a href="https://wa.me/<?= xss_clean($settings['whatsapp'] ?? '5513694241') ?>?text=Merhaba%20NovaDeri%20%C3%BCr%C3%BCnleri%20i%C3%A7in%20yaz%C4%B1yorum" class="whatsapp-btn" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= $base_url ?>/assets/js/main.js"></script>
</body>
</html>
