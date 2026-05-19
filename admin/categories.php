<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once 'includes/auth.php';
requireAdmin();

$categories = json_read('categories.json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    $token = $_POST['csrf_token'] ?? '';
    if (!csrf_verify($token)) {
        $error = 'CSRF doğrulaması başarısız.';
    } else {
        if ($_POST['action'] === 'add' || $_POST['action'] === 'edit') {
            $name = trim($_POST['name'] ?? '');
            $slug = trim($_POST['slug'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $sort_order = intval($_POST['sort_order'] ?? 0);

            if (empty($name)) {
                $error = 'Kategori adı zorunludur.';
            } else {
                if (empty($slug)) {
                    $slug = trim(strtolower(preg_replace('/[^a-zA-Z0-9ığüşöçİĞÜŞÖÇa-z]+/', '-', $name)), '-');
                }

                if ($_POST['action'] === 'add') {
                    $newId = 1;
                    if (!empty($categories)) {
                        $newId = max(array_column($categories, 'id')) + 1;
                    }

                    $image = '';
                    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                        $uploaded = upload_image($_FILES['image']);
                        if ($uploaded) $image = $uploaded;
                    }

                    $categories[] = [
                        'id' => $newId,
                        'name' => $name,
                        'slug' => $slug,
                        'description' => $description,
                        'image' => $image,
                        'sort_order' => $sort_order
                    ];
                    $success = 'Kategori eklendi.';
                } else {
                    $editId = intval($_POST['category_id'] ?? 0);
                    foreach ($categories as &$c) {
                        if ($c['id'] === $editId) {
                            $c['name'] = $name;
                            $c['slug'] = $slug;
                            $c['description'] = $description;
                            $c['sort_order'] = $sort_order;

                            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                                $uploaded = upload_image($_FILES['image']);
                                if ($uploaded) $c['image'] = $uploaded;
                            }
                            $success = 'Kategori güncellendi.';
                            break;
                        }
                    }
                }
                json_write('categories.json', $categories);
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            }
        } elseif ($_POST['action'] === 'delete') {
            $deleteId = intval($_POST['category_id'] ?? 0);
            foreach ($categories as $k => $c) {
                if ($c['id'] === $deleteId) {
                    array_splice($categories, $k, 1);
                    $success = 'Kategori silindi.';
                    break;
                }
            }
            json_write('categories.json', $categories);
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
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
    <title>Kategoriler &ndash; <?= htmlspecialchars(settings_get('site_title') ?? 'NovaDeri') ?> Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 p-0">
            <?php include 'includes/sidebar.php'; ?>
        </div>
        <div class="col-md-10 p-4">
            <div class="d-flex justify-content-between align-items-center">
                <h2 class="section-title mb-0">Kategoriler</h2>
                <button class="btn btn-gold" data-bs-toggle="modal" data-bs-target="#categoryModal" onclick="resetCategoryForm()">
                    <i class="bi bi-plus-lg"></i> Yeni Kategori
                </button>
            </div>

            <?php if ($success): ?>
                <div class="alert alert-success mt-3"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger mt-3"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="card p-4 mt-3">
                <?php if (empty($categories)): ?>
                    <p class="text-muted text-center py-3">Henüz kategori eklenmemiş.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>ID</th><th>Görsel</th><th>Kategori</th><th>Slug</th><th>Sıra</th><th>İşlemler</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($categories as $c): ?>
                                    <tr>
                                        <td>#<?= $c['id'] ?></td>
                                        <td>
                                            <?php if (!empty($c['image'])): ?>
                                                <img src="../<?= htmlspecialchars($c['image']) ?>" style="width: 50px; height: 50px; object-fit: cover; border-radius: 8px;">
                                            <?php else: ?>
                                                <span class="text-muted">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= htmlspecialchars($c['name']) ?></td>
                                        <td><code><?= htmlspecialchars($c['slug']) ?></code></td>
                                        <td><?= $c['sort_order'] ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-gold me-1" onclick='editCategory(<?= htmlspecialchars(json_encode($c, JSON_UNESCAPED_UNICODE)) ?>)'>
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form method="POST" style="display: inline;" onsubmit="return confirm('Kategoriyi silmek istediğinize emin misiniz?')">
                                                <input type="hidden" name="csrf_token" value="<?= $token ?>">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="category_id" value="<?= $c['id'] ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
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

<div class="modal fade" id="categoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="background-color: var(--bg-card); border: 1px solid var(--border);">
            <div class="modal-header" style="border-color: var(--border);">
                <h5 class="modal-title" style="color: var(--gold);" id="categoryModalTitle">Yeni Kategori</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <input type="hidden" name="action" id="catFormAction" value="add">
                    <input type="hidden" name="category_id" id="catFormId" value="0">
                    <input type="hidden" name="csrf_token" value="<?= $token ?>">
                    <div class="mb-3">
                        <label class="form-label">Kategori Adı</label>
                        <input type="text" class="form-control" name="name" id="catFormName" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Slug (boş bırakılırsa otomatik oluşur)</label>
                        <input type="text" class="form-control" name="slug" id="catFormSlug">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Açıklama</label>
                        <textarea class="form-control" name="description" id="catFormDesc" rows="2"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Sıralama</label>
                        <input type="number" class="form-control" name="sort_order" id="catFormOrder" value="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Görsel</label>
                        <input type="file" class="form-control" name="image" accept="image/jpeg,image/png,image/webp">
                        <small class="text-muted">jpg, png, webp</small>
                        <div id="catImagePreview" class="mt-2"></div>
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
<script>
function resetCategoryForm() {
    document.getElementById('categoryModalTitle').textContent = 'Yeni Kategori';
    document.getElementById('catFormAction').value = 'add';
    document.getElementById('catFormId').value = '0';
    document.getElementById('catFormName').value = '';
    document.getElementById('catFormSlug').value = '';
    document.getElementById('catFormDesc').value = '';
    document.getElementById('catFormOrder').value = '0';
    document.getElementById('catImagePreview').innerHTML = '';
}

function editCategory(cat) {
    document.getElementById('categoryModalTitle').textContent = 'Kategori Düzenle';
    document.getElementById('catFormAction').value = 'edit';
    document.getElementById('catFormId').value = cat.id;
    document.getElementById('catFormName').value = cat.name;
    document.getElementById('catFormSlug').value = cat.slug || '';
    document.getElementById('catFormDesc').value = cat.description || '';
    document.getElementById('catFormOrder').value = cat.sort_order || 0;
    if (cat.image) {
        document.getElementById('catImagePreview').innerHTML = '<img src="../' + cat.image + '" style="max-height: 80px; border-radius: 8px;">';
    } else {
        document.getElementById('catImagePreview').innerHTML = '';
    }

    const modal = new bootstrap.Modal(document.getElementById('categoryModal'));
    modal.show();
}
</script>
</body>
</html>
