<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once 'includes/auth.php';
requireAdmin();

$products = json_read('products.json');
$orders = json_read('orders.json');
$pendingOrders = array_filter($orders, fn($o) => $o['status'] === 'Beklemede');
$totalRevenue = array_sum(array_column($orders, 'total'));
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard &ndash; <?= htmlspecialchars(settings_get('site_title') ?? 'NovaDeri') ?> Admin</title>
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
            <h2 class="section-title">Dashboard</h2>
            <div class="row g-4 mt-2">
                <div class="col-md-3">
                    <div class="card p-4 text-center">
                        <i class="bi bi-box" style="font-size: 2rem; color: var(--gold);"></i>
                        <h3 style="color: var(--gold);" class="mt-2"><?= count($products) ?></h3>
                        <p class="text-muted mb-0">Toplam Ürün</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-4 text-center">
                        <i class="bi bi-cart-check" style="font-size: 2rem; color: var(--gold);"></i>
                        <h3 style="color: var(--gold);" class="mt-2"><?= count($orders) ?></h3>
                        <p class="text-muted mb-0">Toplam Sipariş</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-4 text-center">
                        <i class="bi bi-clock-history" style="font-size: 2rem; color: #ffc107;"></i>
                        <h3 style="color: #ffc107;" class="mt-2"><?= count($pendingOrders) ?></h3>
                        <p class="text-muted mb-0">Bekleyen Sipariş</p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card p-4 text-center">
                        <i class="bi bi-currency-dollar" style="font-size: 2rem; color: var(--gold);"></i>
                        <h3 style="color: var(--gold);" class="mt-2"><?= htmlspecialchars(settings_get('currency') ?? '₺') ?><?= number_format($totalRevenue, 2, ',', '.') ?></h3>
                        <p class="text-muted mb-0">Toplam Ciro</p>
                    </div>
                </div>
            </div>

            <div class="card p-4 mt-4">
                <h5 class="mb-3" style="color: var(--gold);">Son Siparişler</h5>
                <?php $recentOrders = array_slice(array_reverse($orders), 0, 5); ?>
                <?php if (empty($recentOrders)): ?>
                    <p class="text-muted">Henüz sipariş yok.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr><th>#</th><th>Müşteri</th><th>Tutar</th><th>Durum</th><th>Tarih</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentOrders as $o): ?>
                                    <tr>
                                        <td>#<?= $o['id'] ?></td>
                                        <td><?= htmlspecialchars($o['customer']['name']) ?></td>
                                        <td><?= htmlspecialchars(settings_get('currency') ?? '₺') ?><?= number_format($o['total'], 2, ',', '.') ?></td>
                                        <td><span class="badge-status badge-<?= str_replace(['ı', 'İ'], ['i', 'i'], mb_strtolower($o['status'])) ?>"><?= htmlspecialchars($o['status']) ?></span></td>
                                        <td><?= htmlspecialchars($o['date']) ?></td>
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
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
