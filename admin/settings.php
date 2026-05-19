<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once 'includes/auth.php';
requireAdmin();

$settings = settings_get();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!csrf_verify($token)) {
        $error = 'CSRF doğrulaması başarısız.';
    } else {
        $newSettings = [
            'whatsapp' => trim($_POST['whatsapp'] ?? ''),
            'site_title' => trim($_POST['site_title'] ?? 'NovaDeri'),
            'site_desc' => trim($_POST['site_desc'] ?? ''),
            'hero_title' => trim($_POST['hero_title'] ?? ''),
            'hero_subtitle' => trim($_POST['hero_subtitle'] ?? ''),
            'currency' => trim($_POST['currency'] ?? '₺'),
            'admin_email' => trim($_POST['admin_email'] ?? ''),
            'site_logo' => $settings['site_logo'] ?? '',
            'hero_image' => $settings['hero_image'] ?? ''
        ];

        if (isset($_FILES['hero_image']) && $_FILES['hero_image']['error'] === UPLOAD_ERR_OK) {
            $uploaded = upload_image($_FILES['hero_image']);
            if ($uploaded) {
                $newSettings['hero_image'] = $uploaded;
            }
        }

        json_write('settings.json', $newSettings);
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $success = 'Ayarlar güncellendi.';
        $settings = $newSettings;
    }
}

$token = csrf_token();
$success = $success ?? null;
$error = $error ?? null;
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ayarlar &ndash; <?= htmlspecialchars(settings_get('site_title') ?? 'NovaDeri') ?> Admin</title>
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
            <h2 class="section-title">Site Ayarları</h2>

            <?php if ($success): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <div class="card p-4 mt-3">
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?= $token ?>">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Site Başlığı</label>
                            <input type="text" class="form-control" name="site_title" value="<?= htmlspecialchars($settings['site_title'] ?? 'NovaDeri') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Para Birimi</label>
                            <input type="text" class="form-control" name="currency" value="<?= htmlspecialchars($settings['currency'] ?? '₺') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">WhatsApp Numarası</label>
                            <input type="text" class="form-control" name="whatsapp" value="<?= htmlspecialchars($settings['whatsapp'] ?? '') ?>" placeholder="5513694241">
                            <small class="text-muted">Ülke koduyla birlikte (başında 0 olmadan)</small>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Admin E-posta</label>
                            <input type="email" class="form-control" name="admin_email" value="<?= htmlspecialchars($settings['admin_email'] ?? '') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Hero Başlık</label>
                            <input type="text" class="form-control" name="hero_title" value="<?= htmlspecialchars($settings['hero_title'] ?? 'Zamansız Derinin Sanatı') ?>">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Hero Alt Başlık</label>
                            <input type="text" class="form-control" name="hero_subtitle" value="<?= htmlspecialchars($settings['hero_subtitle'] ?? 'Premium kalite deri ürünleri') ?>">
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Site Açıklaması</label>
                            <textarea class="form-control" name="site_desc" rows="2"><?= htmlspecialchars($settings['site_desc'] ?? '') ?></textarea>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label">Hero Görseli</label>
                            <input type="file" class="form-control" name="hero_image" accept="image/jpeg,image/png,image/webp">
                            <small class="text-muted">Ana sayfadaki büyük görsel. İzin verilen: jpg, png, webp</small>
                            <?php if (!empty($settings['hero_image'])): ?>
                                <div class="mt-2">
                                    <img src="../<?= htmlspecialchars($settings['hero_image']) ?>" style="max-height: 120px; border-radius: 8px; border: 1px solid var(--border);">
                                    <br><small class="text-muted">Mevcut görsel</small>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-gold"><i class="bi bi-save"></i> Ayarları Kaydet</button>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
