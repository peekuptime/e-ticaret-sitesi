<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once 'includes/auth.php';
requireAdmin();

$products = json_read('products.json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $token = $_POST['csrf_token'] ?? '';
    if (!csrf_verify($token)) {
        $error = 'CSRF doğrulaması başarısız.';
    } else {
        if ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
            $name = trim($_POST['name'] ?? '');
            $price = floatval($_POST['price'] ?? 0);
            $description = trim($_POST['description'] ?? '');
            $category_id = intval($_POST['category_id'] ?? 0);
            $has_colors = isset($_POST['has_colors']) ? true : false;
            $has_sizes = isset($_POST['has_sizes']) ? true : false;

            if (empty($name) || $price <= 0) {
                $error = 'Ürün adı ve geçerli bir fiyat giriniz.';
            } else {
                $image = $_POST['existing_image'] ?? '';

                if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                    $uploaded = upload_image($_FILES['image']);
                    if ($uploaded) {
                        $image = $uploaded;
                    }
                }

                if (empty($image)) {
                    $error = 'Ürün görseli zorunludur.';
                } else {
                    $colors = [];
                    if ($has_colors && isset($_POST['color_name'])) {
                        foreach ($_POST['color_name'] as $i => $cname) {
                            $cname = trim($cname);
                            $chex = trim($_POST['color_hex'][$i] ?? '#000000');
                            if (!empty($cname)) {
                                $colors[] = ['name' => $cname, 'hex' => $chex];
                            }
                        }
                    }

                    $sizes = [];
                    if ($has_sizes && isset($_POST['size_name'])) {
                        foreach ($_POST['size_name'] as $sname) {
                            $sname = trim($sname);
                            if (!empty($sname)) {
                                $sizes[] = $sname;
                            }
                        }
                    }

                    $productData = [
                        'name' => $name,
                        'price' => $price,
                        'description' => $description,
                        'category_id' => $category_id,
                        'image' => $image,
                        'has_colors' => $has_colors,
                        'has_sizes' => $has_sizes,
                        'colors' => $colors,
                        'sizes' => $sizes
                    ];

                    if ($_POST['action'] === 'add') {
                        $newId = 1;
                        if (!empty($products)) {
                            $newId = max(array_column($products, 'id')) + 1;
                        }
                        $productData['id'] = $newId;
                        $products[] = $productData;
                        $success = 'Ürün eklendi.';
                    } else {
                        $editId = intval($_POST['product_id'] ?? 0);
                        foreach ($products as &$p) {
                            if ($p['id'] === $editId) {
                                $p['name'] = $name;
                                $p['price'] = $price;
                                $p['description'] = $description;
                                $p['category_id'] = $category_id;
                                if ($image) $p['image'] = $image;
                                $p['has_colors'] = $has_colors;
                                $p['has_sizes'] = $has_sizes;
                                $p['colors'] = $colors;
                                $p['sizes'] = $sizes;
                                $success = 'Ürün güncellendi.';
                                break;
                            }
                        }
                    }
                    json_write('products.json', $products);
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                }
            }
        }
    }
}

$success = $success ?? null;
$error = $error ?? null;
$token = csrf_token();
$categories = json_read('categories.json');
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ürün Yönetimi &ndash; <?= htmlspecialchars(settings_get('site_title') ?? 'NovaDeri') ?> Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .color-swatch-list { display: flex; flex-wrap: wrap; gap: 6px; }
        .color-swatch-item { display: flex; align-items: center; gap: 8px; padding: 6px 10px; background: var(--bg-light); border-radius: 8px; border: 1px solid var(--border); }
        .color-swatch-item .swatch { width: 24px; height: 24px; border-radius: 50%; border: 2px solid var(--border); flex-shrink: 0; }
        .size-badge-item { display: inline-flex; align-items: center; gap: 6px; padding: 4px 12px; background: var(--bg-light); border-radius: 8px; border: 1px solid var(--border); font-size: 0.85rem; color: var(--text-light); }
        .variant-section { border: 1px solid var(--border); border-radius: 10px; padding: 16px; margin-top: 12px; }
        .variant-section label { font-weight: 600; }
        .color-input-row { display: flex; gap: 8px; align-items: center; margin-bottom: 8px; }
        .color-input-row input[type="color"] { width: 50px; height: 40px; padding: 2px; border-radius: 6px; border: 1px solid var(--border); background: var(--bg-light); cursor: pointer; }
        .color-input-row input[type="text"] { flex: 1; }
        .size-input-row { display: flex; gap: 8px; align-items: center; margin-bottom: 8px; }
        .size-input-row input { flex: 1; }
        .btn-add-row { font-size: 0.8rem; padding: 6px 14px; margin-top: 4px; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0">
            <?php include 'includes/sidebar.php'; ?>
        </div>
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="section-title mb-0">Ürün Yönetimi</h2>
                <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#productModal" onclick="resetForm()">
                    <i class="bi bi-plus-lg"></i> Yeni Ürün
                </button>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success mt-3"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger mt-3"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="card p-4 mt-3">
                <?php if (empty($products)): ?>
                    <p class="text-muted text-center py-3">Henüz ürün eklenmemiş.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th><th>Görsel</th><th>Ürün Adı</th><th>Kategori</th><th>Fiyat</th><th>Varyant</th><th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $p): ?>
                                    <?php $variantInfo = []; ?>
                                    <?php if (!empty($p['has_colors']) && !empty($p['colors'])): ?>
                                        <?php $variantInfo[] = count($p['colors']) . ' renk'; ?>
                                    <?php endif; ?>
                                    <?php if (!empty($p['has_sizes']) && !empty($p['sizes'])): ?>
                                        <?php $variantInfo[] = count($p['sizes']) . ' beden'; ?>
                                    <?php endif; ?>
                                    <tr>
                                        <td>#<?= $p['id'] ?></td>
                                        <td><img src="../<?= htmlspecialchars($p['image']) ?>" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;"></td>
                                        <td><?= htmlspecialchars($p['name']) ?></td>
                                        <td>
                                            <?php
                                            $catName = '—';
                                            foreach ($categories as $cat) {
                                                if ($cat['id'] === ($p['category_id'] ?? 0)) {
                                                    $catName = htmlspecialchars($cat['name']);
                                                    break;
                                                }
                                            }
                                            echo $catName;
                                            ?>
                                        </td>
                                        <td><?= htmlspecialchars(settings_get('currency') ?? '₺') ?><?= number_format($p['price'], 2, ',', '.') ?></td>
                                        <td><span class="text-muted small"><?= !empty($variantInfo) ? implode(', ', $variantInfo) : '—' ?></span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-gold me-1" onclick='editProduct(<?= htmlspecialchars(json_encode($p, JSON_UNESCAPED_UNICODE)) ?>)'>
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger delete-btn" data-id="<?= $p['id'] ?>" data-csrf="<?= $token ?>">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="productModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="background-color: var(--bg-card); border: 1px solid var(--border);">
            <div class="modal-header" style="border-color: var(--border);">
                <h5 class="modal-title" style="color: var(--gold);" id="modalTitle">Yeni Ürün Ekle</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" id="formAction" value="add">
                    <input type="hidden" name="product_id" id="formProductId" value="0">
                    <input type="hidden" name="csrf_token" value="<?= $token ?>">
                    <input type="hidden" name="existing_image" id="formExistingImage" value="">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Ürün Adı</label>
                            <input type="text" class="form-control" name="name" id="formName" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Fiyat (₺)</label>
                            <input type="number" step="0.01" class="form-control" name="price" id="formPrice" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Açıklama</label>
                            <textarea class="form-control" name="description" id="formDesc" rows="3"></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Görsel</label>
                            <input type="file" class="form-control" name="image" accept="image/jpeg,image/png,image/webp" id="formImage">
                            <small class="text-muted">İzin verilen: jpg, png, webp</small>
                            <div id="imagePreview" class="mt-2"></div>
                        </div>
                        <div class="col-12">
                            <label class="form-label">Kategori</label>
                            <select class="form-select" name="category_id" id="formCategory">
                                <option value="0">Kategori seçilmedi</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="col-12">
                            <hr style="border-color: var(--border);">
                            <h6 style="color: var(--gold); font-weight: 600; margin-bottom: 12px;">Ürün Varyantları</h6>

                            <div class="d-flex gap-4 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="has_colors" name="has_colors" onchange="toggleColors(this.checked)">
                                    <label class="form-check-label" for="has_colors" style="color: var(--text-light);">Renk Seçeneği Var</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="has_sizes" name="has_sizes" onchange="toggleSizes(this.checked)">
                                    <label class="form-check-label" for="has_sizes" style="color: var(--text-light);">Beden Seçeneği Var</label>
                                </div>
                            </div>

                            <div id="colorsSection" class="variant-section d-none">
                                <label style="color: var(--gold);">Renkler</label>
                                <div id="colorsContainer"></div>
                                <button type="button" class="btn btn-outline-gold btn-sm btn-add-row" onclick="addColorRow()">
                                    <i class="bi bi-plus"></i> Renk Ekle
                                </button>
                            </div>

                            <div id="sizesSection" class="variant-section d-none">
                                <label style="color: var(--gold);">Bedenler</label>
                                <div id="sizesContainer"></div>
                                <button type="button" class="btn btn-outline-gold btn-sm btn-add-row" onclick="addSizeRow()">
                                    <i class="bi bi-plus"></i> Beden Ekle
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-color: var(--border);">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">İptal</button>
                    <button type="submit" class="btn btn-gold">Kaydet</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/admin.js"></script>
<script>
let colorRowCount = 0;
let sizeRowCount = 0;

function toggleColors(checked) {
    document.getElementById('colorsSection').classList.toggle('d-none', !checked);
    if (checked && colorRowCount === 0) addColorRow();
}

function toggleSizes(checked) {
    document.getElementById('sizesSection').classList.toggle('d-none', !checked);
    if (checked && sizeRowCount === 0) addSizeRow();
}

function addColorRow(name, hex) {
    colorRowCount++;
    const container = document.getElementById('colorsContainer');
    const div = document.createElement('div');
    div.className = 'color-input-row';
    div.id = 'colorRow_' + colorRowCount;
    div.innerHTML = `
        <input type="color" name="color_hex[]" value="${hex || '#8B6914'}">
        <input type="text" class="form-control" name="color_name[]" placeholder="Renk adı (örn: Siyah)" value="${name || ''}">
        <button type="button" class="btn btn-sm" style="color: var(--danger);" onclick="removeRow('colorRow_${colorRowCount}')">
            <i class="bi bi-x-lg"></i>
        </button>
    `;
    container.appendChild(div);
}

function addSizeRow(name) {
    sizeRowCount++;
    const container = document.getElementById('sizesContainer');
    const div = document.createElement('div');
    div.className = 'size-input-row';
    div.id = 'sizeRow_' + sizeRowCount;
    div.innerHTML = `
        <input type="text" class="form-control" name="size_name[]" placeholder="Beden (örn: M)" value="${name || ''}">
        <button type="button" class="btn btn-sm" style="color: var(--danger);" onclick="removeRow('sizeRow_${sizeRowCount}')">
            <i class="bi bi-x-lg"></i>
        </button>
    `;
    container.appendChild(div);
}

function removeRow(id) {
    const el = document.getElementById(id);
    if (el) el.remove();
}

function resetForm() {
    document.getElementById('modalTitle').textContent = 'Yeni Ürün Ekle';
    document.getElementById('formAction').value = 'add';
    document.getElementById('formProductId').value = '0';
    document.getElementById('formName').value = '';
    document.getElementById('formPrice').value = '';
    document.getElementById('formDesc').value = '';
    document.getElementById('formImage').value = '';
    document.getElementById('formExistingImage').value = '';
    document.getElementById('imagePreview').innerHTML = '';

    document.getElementById('has_colors').checked = false;
    document.getElementById('has_sizes').checked = false;
    toggleColors(false);
    toggleSizes(false);
    document.getElementById('colorsContainer').innerHTML = '';
    document.getElementById('sizesContainer').innerHTML = '';
    colorRowCount = 0;
    sizeRowCount = 0;
}

function editProduct(product) {
    document.getElementById('modalTitle').textContent = 'Ürün Düzenle';
    document.getElementById('formAction').value = 'edit';
    document.getElementById('formProductId').value = product.id;
    document.getElementById('formName').value = product.name;
    document.getElementById('formPrice').value = product.price;
    document.getElementById('formDesc').value = product.description;
    document.getElementById('formExistingImage').value = product.image;
    document.getElementById('imagePreview').innerHTML = '<img src="../' + product.image + '" style="max-height: 100px; border-radius: 8px;">';

    document.getElementById('formCategory').value = product.category_id || 0;

    document.getElementById('has_colors').checked = !!product.has_colors;
    document.getElementById('has_sizes').checked = !!product.has_sizes;

    document.getElementById('colorsContainer').innerHTML = '';
    document.getElementById('sizesContainer').innerHTML = '';
    colorRowCount = 0;
    sizeRowCount = 0;

    toggleColors(!!product.has_colors);
    toggleSizes(!!product.has_sizes);

    if (product.colors && product.colors.length > 0) {
        product.colors.forEach(function(c) {
            addColorRow(c.name, c.hex);
        });
    }

    if (product.sizes && product.sizes.length > 0) {
        product.sizes.forEach(function(s) {
            addSizeRow(s);
        });
    }

    const modal = new bootstrap.Modal(document.getElementById('productModal'));
    modal.show();
}
</script>
</body>
</html>
