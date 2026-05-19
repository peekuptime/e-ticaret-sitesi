let cart = JSON.parse(localStorage.getItem('novaDeriCart')) || [];
let detailSelectedColor = null;
let detailSelectedSize = null;

function getImageBase() {
    return window.location.pathname.includes('/pages/') ? '../' : '';
}

function saveCart() {
    localStorage.setItem('novaDeriCart', JSON.stringify(cart));
    updateCartUI();
}

function addToCart(id, name, price, image, color, size) {
    const key = id + '|' + (color || '') + '|' + (size || '');
    const existing = cart.find(item => item.cartKey === key);
    if (existing) {
        existing.quantity += 1;
    } else {
        cart.push({
            cartKey: key,
            id,
            name,
            price: parseFloat(price),
            image,
            color: color || null,
            size: size || null,
            quantity: 1
        });
    }
    saveCart();
    const variantText = [color, size].filter(Boolean).join(', ');
    showToast('"' + name + (variantText ? ' (' + variantText + ')' : '') + '" sepete eklendi!');
}

function removeFromCart(cartKey) {
    cart = cart.filter(item => item.cartKey !== cartKey);
    saveCart();
    renderCart();
}

function updateQuantity(cartKey, delta) {
    const item = cart.find(i => i.cartKey === cartKey);
    if (item) {
        item.quantity = Math.max(1, item.quantity + delta);
        saveCart();
        renderCart();
    }
}

function getCartTotal() {
    return cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
}

function getCartCount() {
    return cart.reduce((sum, item) => sum + item.quantity, 0);
}

function updateCartUI() {
    const badge = document.getElementById('cartCount');
    if (badge) badge.textContent = getCartCount();
}

function renderCart() {
    const container = document.getElementById('cartItems');
    const emptyEl = document.getElementById('emptyCart');
    const totalItems = document.getElementById('totalItems');
    const totalPrice = document.getElementById('totalPrice');

    if (!container) return;

    if (cart.length === 0) {
        container.innerHTML = '';
        if (emptyEl) emptyEl.classList.remove('d-none');
        if (totalItems) totalItems.textContent = '0';
        if (totalPrice) totalPrice.textContent = '₺0,00';
        updateCartUI();
        return;
    }

    if (emptyEl) emptyEl.classList.add('d-none');

    const imgBase = getImageBase();
    let html = '';
    cart.forEach(item => {
        const variantText = [item.color, item.size].filter(Boolean).join(' / ');
        html += `
            <div class="col-12">
                <div class="card p-3">
                    <div class="row align-items-center">
                        <div class="col-md-2 col-4">
                            <img src="${imgBase}${item.image}" alt="${item.name}" class="img-fluid rounded" style="max-height: 80px; object-fit: cover;">
                        </div>
                        <div class="col-md-3 col-8">
                            <h6 class="mb-0" style="color: var(--gold);">${item.name}</h6>
                            ${variantText ? '<small class="text-muted">' + variantText + '</small>' : ''}
                        </div>
                        <div class="col-md-2 col-4 mt-2 mt-md-0">
                            <span class="price" style="font-size: 1rem;">₺${item.price.toFixed(2).replace('.', ',')}</span>
                        </div>
                        <div class="col-md-3 col-4 mt-2 mt-md-0">
                            <div class="input-group input-group-sm" style="max-width: 130px;">
                                <button class="btn btn-outline-gold" onclick="updateQuantity('${item.cartKey}', -1)">-</button>
                                <input type="text" class="form-control text-center" value="${item.quantity}" readonly>
                                <button class="btn btn-outline-gold" onclick="updateQuantity('${item.cartKey}', 1)">+</button>
                            </div>
                        </div>
                        <div class="col-md-1 col-4 mt-2 mt-md-0 text-end">
                            <span class="price" style="font-size: 1rem;">₺${(item.price * item.quantity).toFixed(2).replace('.', ',')}</span>
                        </div>
                        <div class="col-md-1 col-4 mt-2 mt-md-0 text-end">
                            <button class="btn btn-sm" style="color: var(--danger);" onclick="removeFromCart('${item.cartKey}')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });

    container.innerHTML = html;
    if (totalItems) totalItems.textContent = getCartCount();
    if (totalPrice) totalPrice.textContent = '₺' + getCartTotal().toFixed(2).replace('.', ',');
    updateCartUI();
}

function renderOrderSummary() {
    const summary = document.getElementById('orderSummary');
    const total = document.getElementById('checkoutTotal');
    if (!summary) return;

    if (cart.length === 0) {
        summary.innerHTML = '<p class="text-muted">Sepetiniz boş.</p>';
        if (total) total.textContent = '₺0,00';
        return;
    }

    let html = '';
    cart.forEach(item => {
        const variantText = [item.color, item.size].filter(Boolean).join(', ');
        html += `
            <div class="d-flex justify-content-between mb-2">
                <span class="text-muted">${item.name}${variantText ? ' <small>(' + variantText + ')</small>' : ''} x${item.quantity}</span>
                <span style="color: var(--gold);">₺${(item.price * item.quantity).toFixed(2).replace('.', ',')}</span>
            </div>
        `;
    });
    summary.innerHTML = html;
    if (total) total.textContent = '₺' + getCartTotal().toFixed(2).replace('.', ',');
}

function showToast(message) {
    const existing = document.querySelector('.toast-notification');
    if (existing) existing.remove();

    const toast = document.createElement('div');
    toast.className = 'toast-notification';
    toast.style.cssText = `
        position: fixed; top: 20px; right: 20px; z-index: 99999;
        background: var(--bg-card); border: 1px solid var(--gold);
        color: var(--text-light); padding: 15px 25px; border-radius: 10px;
        font-weight: 500; box-shadow: 0 5px 20px rgba(0,0,0,0.5);
        animation: slideIn 0.3s ease; max-width: 350px;
    `;
    toast.innerHTML = '<i class="bi bi-check-circle" style="color: var(--gold);"></i> ' + message;

    document.body.appendChild(toast);
    setTimeout(() => {
        toast.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => toast.remove(), 300);
    }, 2500);
}

function selectDetailColor(el, name) {
    document.querySelectorAll('#detailColors .color-option').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
    detailSelectedColor = name;
    const label = document.getElementById('detailSelectedColor');
    if (label) label.innerHTML = 'Seçilen: <strong>' + name + '</strong>';
}

function selectDetailSize(el, size) {
    document.querySelectorAll('#detailSizes .size-option').forEach(s => s.classList.remove('active'));
    el.classList.add('active');
    detailSelectedSize = size;
    const label = document.getElementById('detailSelectedSize');
    if (label) label.innerHTML = 'Seçilen: <strong>' + size + '</strong>';
}

function detailQty(delta) {
    const input = document.getElementById('detailQty');
    if (!input) return;
    const val = parseInt(input.value) + delta;
    if (val >= 1 && val <= 99) input.value = val;
}

document.addEventListener('DOMContentLoaded', function() {
    updateCartUI();

    document.querySelectorAll('.add-to-cart').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            e.preventDefault();
            const hasVariants = this.dataset.hasVariants === '1';
            if (hasVariants) {
                const url = this.dataset.detailUrl;
                if (url) window.location.href = url;
                return;
            }
            addToCart(
                parseInt(this.dataset.id),
                this.dataset.name,
                parseFloat(this.dataset.price),
                this.dataset.image
            );
        });
    });

    const detailBtn = document.getElementById('detailAddToCart');
    if (detailBtn) {
        detailBtn.addEventListener('click', function() {
            const qty = parseInt(document.getElementById('detailQty').value) || 1;
            const hasVariants = this.dataset.hasVariants === '1';

            let color = null;
            let size = null;

            if (hasVariants) {
                if (document.getElementById('detailColors')) {
                    const activeColor = document.querySelector('#detailColors .color-option.active');
                    if (activeColor) color = activeColor.dataset.colorName;
                }
                if (document.getElementById('detailSizes')) {
                    const activeSize = document.querySelector('#detailSizes .size-option.active');
                    if (activeSize) size = activeSize.textContent.trim();
                }
            }

            for (let i = 0; i < qty; i++) {
                addToCart(
                    parseInt(this.dataset.id),
                    this.dataset.name,
                    parseFloat(this.dataset.price),
                    this.dataset.image,
                    color,
                    size
                );
            }
        });
    }

    if (document.getElementById('cartItems')) renderCart();
    if (document.getElementById('orderSummary')) renderOrderSummary();

    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            e.preventDefault();
            if (cart.length === 0) {
                showToast('Sepetiniz boş!');
                return;
            }

            const formData = new FormData(this);
            const data = {
                csrf_token: formData.get('csrf_token'),
                name: formData.get('name'),
                phone: formData.get('phone'),
                email: formData.get('email'),
                address: formData.get('address'),
                note: formData.get('note'),
                items: cart.map(item => ({
                    id: item.id,
                    name: item.name,
                    price: item.price,
                    quantity: item.quantity,
                    image: item.image,
                    color: item.color,
                    size: item.size
                }))
            };

            const btn = this.querySelector('button[type="submit"]');
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> İşleniyor...';

            fetch('../api/place_order.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(result => {
                const resultDiv = document.getElementById('orderResult');
                if (result.success) {
                    resultDiv.innerHTML = `
                        <div class="alert" style="background-color: #155724; border: 1px solid #28a745; color: #28a745;">
                            <i class="bi bi-check-circle-fill"></i>
                            <strong>Siparişiniz Alındı!</strong><br>
                            Sipariş Numaranız: <strong>#${result.order_id}</strong><br>
                            Kısa süre içinde sizinle iletişime geçeceğiz.
                        </div>
                    `;
                    cart = [];
                    saveCart();
                    checkoutForm.reset();
                    renderOrderSummary();
                } else {
                    resultDiv.innerHTML = `
                        <div class="alert alert-danger">
                            <i class="bi bi-exclamation-triangle-fill"></i> ${result.error || 'Bir hata oluştu.'}
                        </div>
                    `;
                }
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-check-circle"></i> Siparişi Onayla';
            })
            .catch(() => {
                document.getElementById('orderResult').innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle-fill"></i> Bir hata oluştu. Lütfen tekrar deneyin.
                    </div>
                `;
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-check-circle"></i> Siparişi Onayla';
            });
        });
    }
});
