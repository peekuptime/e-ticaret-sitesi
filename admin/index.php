<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once '../includes/auth.php';

if (isAdmin()) {
    redirect('dashboard.php');
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Giriş &ndash; <?= htmlspecialchars(settings_get('site_title') ?? 'NovaDeri') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .login-card { max-width: 420px; margin: 100px auto; }
        .login-logo { font-size: 2.5rem; color: var(--gold); text-align: center; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="login-card">
            <div class="login-logo">Nova<span style="color: var(--text-light);">Deri</span></div>
            <div class="card p-4">
                <h5 class="text-center mb-4" style="color: var(--gold);">Yönetici Paneli</h5>
                <div id="loginAlert" class="alert d-none"></div>
                <form id="loginForm">
                    <div class="mb-3">
                        <label class="form-label">Kullanıcı Adı</label>
                        <input type="text" class="form-control" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Şifre</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <button type="submit" class="btn btn-gold w-100">Giriş Yap</button>
                </form>
                <div class="text-center mt-3">
                    <a href="../index.php" class="small"><i class="bi bi-arrow-left"></i> Siteye Dön</a>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/admin.js"></script>
</body>
</html>
