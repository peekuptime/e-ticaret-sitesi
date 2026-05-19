document.addEventListener('DOMContentLoaded', function() {
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const formData = new FormData(this);
            const data = {
                username: formData.get('username'),
                password: formData.get('password')
            };

            fetch('../api/admin_login.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            })
            .then(res => res.json())
            .then(result => {
                const alert = document.getElementById('loginAlert');
                if (result.success) {
                    window.location.href = 'dashboard.php';
                } else {
                    alert.className = 'alert alert-danger';
                    alert.textContent = result.error || 'Giriş başarısız.';
                    alert.classList.remove('d-none');
                }
            })
            .catch(() => {
                const alert = document.getElementById('loginAlert');
                alert.className = 'alert alert-danger';
                alert.textContent = 'Bir hata oluştu.';
                alert.classList.remove('d-none');
            });
        });
    }

    document.querySelectorAll('.status-select').forEach(select => {
        select.addEventListener('change', function() {
            const orderId = parseInt(this.dataset.orderId);
            const newStatus = this.value;
            const csrfToken = this.dataset.csrf;

            fetch('../api/update_order_status.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    order_id: orderId,
                    status: newStatus,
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

    document.querySelectorAll('.delete-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            if (!confirm('Bu ürünü silmek istediğinize emin misiniz?')) return;
            const id = parseInt(this.dataset.id);
            const token = this.dataset.csrf;

            fetch('../api/delete_product.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ id, csrf_token: token })
            })
            .then(res => res.json())
            .then(result => {
                if (result.success) {
                    location.reload();
                } else {
                    alert(result.error || 'Silme başarısız.');
                }
            })
            .catch(() => alert('Bir hata oluştu.'));
        });
    });
});
