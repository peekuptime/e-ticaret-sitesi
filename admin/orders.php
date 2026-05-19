<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
require_once 'includes/auth.php';
requireAdmin();

$orders = json_read('orders.json');
$orders = array_reverse($orders);
$token = csrf_token();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sipariş Yönetimi &ndash; <?= htmlspecialchars(settings_get('site_title') ?? 'NovaDeri') ?> Admin</title>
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
            <h2 class="section-title">Sipariş Yönetimi</h2>

            <div class="card p-4 mt-3">
                <?php if (empty($orders)): ?>
                    <p class="text-muted text-center py-3">Henüz sipariş yok.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Sipariş No</th>
                                    <th>Müşteri</th>
                                    <th>Telefon</th>
                                    <th>Ürünler</th>
                                    <th>Tutar</th>
                                    <th>Takip Kodu</th>
                                    <th>Durum</th>
                                    <th>Tarih</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $o): ?>
                                    <tr>
                                        <td><strong>#<?= $o['id'] ?></strong></td>
                                        <td><?= htmlspecialchars($o['customer']['name']) ?></td>
                                        <td><?= htmlspecialchars($o['customer']['phone']) ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-gold" onclick='openOrderModal(<?= htmlspecialchars(json_encode($o, JSON_UNESCAPED_UNICODE)) ?>)'>
                                                <?= count($o['items']) ?> ürün
                                            </button>
                                        </td>
                                        <td><?= htmlspecialchars(settings_get('currency') ?? '₺') ?><?= number_format($o['total'], 2, ',', '.') ?></td>
                                        <td>
                                            <?php if (!empty($o['tracking_code'])): ?>
                                                <span class="small" style="word-break: break-all;">
                                                    <?= htmlspecialchars($o['tracking_code']) ?>
                                                    <?php if (!empty($o['tracking_link'])): ?>
                                                        <a href="<?= htmlspecialchars($o['tracking_link']) ?>" target="_blank" rel="noopener noreferrer" style="color: var(--gold);">
                                                            <i class="bi bi-box-arrow-up-right"></i>
                                                        </a>
                                                    <?php endif; ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted small">&mdash;</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <select class="form-select form-select-sm status-select" data-order-id="<?= $o['id'] ?>" data-csrf="<?= $token ?>" style="width: auto;">
                                                <option value="Beklemede" <?= $o['status'] === 'Beklemede' ? 'selected' : '' ?>>Beklemede</option>
                                                <option value="Kargolandı" <?= $o['status'] === 'Kargolandı' ? 'selected' : '' ?>>Kargolandı</option>
                                            </select>
                                        </td>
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

<div class="modal fade" id="orderDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content" style="background-color: var(--bg-card); border: 1px solid var(--border);">
            <div class="modal-header" style="border-color: var(--border);">
                <h5 class="modal-title" style="color: var(--gold);" id="orderModalTitle">Sipariş Detayı</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="orderModalBody"></div>
            <div class="modal-footer" style="border-color: var(--border);">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Kapat</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="trackingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-sm">
        <div class="modal-content" style="background-color: var(--bg-card); border: 1px solid var(--border);">
            <div class="modal-header" style="border-color: var(--border);">
                <h5 class="modal-title" style="color: var(--gold);">Takip Kodu Düzenle</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="trackingOrderId">
                <input type="hidden" id="trackingCsrf" value="<?= $token ?>">
                <div class="mb-3">
                    <label class="form-label">Takip Kodu</label>
                    <input type="text" class="form-control" id="trackingCodeInput">
                </div>
                <div class="mb-3">
                    <label class="form-label">Takip Linki</label>
                    <input type="url" class="form-control" id="trackingLinkInput" placeholder="https://...">
                </div>
                <button class="btn btn-gold w-100" onclick="saveTracking()"><i class="bi bi-save"></i> Kaydet</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../assets/js/admin.js"></script>
<script>
const currency = '<?= htmlspecialchars(settings_get('currency') ?? '₺') ?>';
const csrfToken = '<?= $token ?>';

function openOrderModal(order) {
    let itemsHtml = '';
    order.items.forEach(function(item) {
        const variant = [item.color, item.size].filter(Boolean).join(', ');
        itemsHtml += '<tr><td>' + item.name + (variant ? ' <small class="text-muted">(' + variant + ')</small>' : '') + '</td><td>' + item.quantity + '</td><td>' + currency + (item.price * item.quantity).toFixed(2).replace('.', ',') + '</td></tr>';
    });

    document.getElementById('orderModalTitle').textContent = 'Sipariş #' + order.id;
    document.getElementById('orderModalBody').innerHTML = `
        <p><strong>Müşteri:</strong> ${order.customer.name}</p>
        <p><strong>Telefon:</strong> ${order.customer.phone}</p>
        <p><strong>E-posta:</strong> ${order.customer.email || '-'}</p>
        <p><strong>Adres:</strong> ${order.customer.address}</p>
        ${order.customer.note ? '<p><strong>Not:</strong> ' + order.customer.note + '</p>' : ''}
        ${order.tracking_code ? '<p><strong>Takip Kodu:</strong> ' + order.tracking_code + '</p>' : ''}
        <hr style="border-color: var(--border);">
        <h6 style="color: var(--gold);">Ürünler</h6>
        <table class="table table-sm">
            <thead><tr><th>Ürün</th><th>Adet</th><th>Fiyat</th></tr></thead>
            <tbody>${itemsHtml}</tbody>
        </table>
        <hr style="border-color: var(--border);">
        <div class="d-flex justify-content-between">
            <span style="color: var(--gold); font-weight: 600;">Toplam:</span>
            <span style="color: var(--gold); font-weight: 600;">${currency}${order.total.toFixed(2).replace('.', ',')}</span>
        </div>
    `;

    const modal = new bootstrap.Modal(document.getElementById('orderDetailModal'));
    modal.show();
}

function openTrackingModal(orderId, code, link) {
    document.getElementById('trackingOrderId').value = orderId;
    document.getElementById('trackingCodeInput').value = code || '';
    document.getElementById('trackingLinkInput').value = link || '';
    const modal = new bootstrap.Modal(document.getElementById('trackingModal'));
    modal.show();
}

function saveTracking() {
    const orderId = parseInt(document.getElementById('trackingOrderId').value);
    const code = document.getElementById('trackingCodeInput').value.trim();
    const link = document.getElementById('trackingLinkInput').value.trim();

    fetch('../api/update_order_status.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
            order_id: orderId,
            status: 'Kargolandı',
            tracking_code: code,
            tracking_link: link,
            csrf_token: csrfToken
        })
    })
    .then(res => res.json())
    .then(result => {
        if (result.success) {
            location.reload();
        } else {
            alert(result.error || 'Güncelleme başarısız.');
        }
    })
    .catch(() => alert('Bir hata oluştu.'));
}

document.querySelectorAll('.status-select').forEach(select => {
    select.addEventListener('change', function() {
        const orderId = parseInt(this.dataset.orderId);
        const newStatus = this.value;

        if (newStatus === 'Kargolandı') {
            fetch('../api/get_order.php?order_id=' + orderId)
                .then(res => res.json())
                .then(order => {
                    openTrackingModal(orderId, order.tracking_code || '', order.tracking_link || '');
                })
                .catch(() => {
                    openTrackingModal(orderId, '', '');
                });
            this.value = 'Beklemede';
            return;
        }

        fetch('../api/update_order_status.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                order_id: orderId,
                status: newStatus,
                tracking_code: '',
                tracking_link: '',
                csrf_token: csrfToken
            })
        })
        .then(res => res.json())
        .then(result => {
            if (result.success) {
                location.reload();
            } else {
                alert(result.error || 'Güncelleme başarısız.');
            }
        })
        .catch(() => alert('Bir hata oluştu.'));
    });
});
</script>
</body>
</html>
