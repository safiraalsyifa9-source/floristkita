document.addEventListener('DOMContentLoaded', function () {
    // Konfirmasi aksi sensitif (hapus / batal / nonaktifkan)
    document.querySelectorAll('form[data-confirm]').forEach(function (f) {
        f.addEventListener('submit', function (e) {
            if (!window.confirm(f.dataset.confirm)) {
                e.preventDefault();
            }
        });
    });

    // Pratinjau gambar upload tunggal
    document.querySelectorAll('input[type=file][data-preview]').forEach(function (inp) {
        inp.addEventListener('change', function () {
            var target = document.querySelector(inp.dataset.preview);
            if (target && inp.files && inp.files[0]) {
                target.src = URL.createObjectURL(inp.files[0]);
                target.classList.remove('d-none');
            }
        });
    });

    // Sidebar mobile drawer toggle
    var toggleBtn = document.getElementById('sidebarToggle');
    var sidebar = document.querySelector('.sidebar');
    var backdrop = document.getElementById('sidebarBackdrop');
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            if (backdrop) backdrop.classList.toggle('show');
        });
    }
    if (backdrop && sidebar) {
        backdrop.addEventListener('click', function () {
            sidebar.classList.remove('show');
            backdrop.classList.remove('show');
        });
    }

    // Galeri foto detail produk
    var mainPhoto = document.getElementById('productMainPhoto');
    document.querySelectorAll('.gallery-thumb').forEach(function (thumb) {
        thumb.addEventListener('click', function () {
            if (mainPhoto) {
                mainPhoto.src = thumb.dataset.src || thumb.src;
            }
            document.querySelectorAll('.gallery-thumb').forEach(function (t) {
                t.classList.remove('active');
            });
            thumb.classList.add('active');
        });
    });

    // Toggle lihat/sembunyikan password
    document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var inp = document.querySelector(btn.dataset.togglePassword);
            if (!inp) return;
            var isPass = inp.type === 'password';
            inp.type = isPass ? 'text' : 'password';
            var icon = btn.querySelector('i');
            if (icon) {
                icon.className = isPass ? 'fa-regular fa-eye-slash' : 'fa-regular fa-eye';
            }
        });
    });

    // AJAX Wishlist toggle (gracefully falls back to standard form submit)
    document.querySelectorAll('form.js-wishlist-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var token = document.querySelector('meta[name="csrf-token"]');
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token ? token.content : '',
                    'Accept': 'application/json',
                },
            })
                .then(function (r) {
                    if (r.status === 401) {
                        window.location.href = '/login';
                        return null;
                    }
                    return r.json();
                })
                .then(function (data) {
                    if (!data) return;
                    var btn = form.querySelector('button');
                    if (btn) {
                        btn.classList.toggle('active', data.saved);
                        var ic = btn.querySelector('i');
                        if (ic) ic.className = (data.saved ? 'fa-solid' : 'fa-regular') + ' fa-heart';
                    }
                    var badge = document.getElementById('navWishlistBadge');
                    if (badge && typeof data.count !== 'undefined') {
                        badge.textContent = data.count;
                        badge.classList.toggle('d-none', data.count < 1);
                    }
                })
                .catch(function () {
                    form.submit();
                });
        });
    });

    // AJAX Like toggle komunitas
    document.querySelectorAll('form.js-like-form').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            var token = document.querySelector('meta[name="csrf-token"]');
            fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': token ? token.content : '',
                    'Accept': 'application/json',
                },
            })
                .then(function (r) { return r.json(); })
                .then(function (data) {
                    var btn = form.querySelector('button');
                    var countEl = form.querySelector('.js-like-count');
                    if (btn) {
                        btn.classList.toggle('btn-rose', data.liked);
                        btn.classList.toggle('btn-outline-rose', !data.liked);
                        var ic = btn.querySelector('i');
                        if (ic) ic.className = (data.liked ? 'fa-solid' : 'fa-regular') + ' fa-heart';
                    }
                    if (countEl) countEl.textContent = data.count;
                })
                .catch(function () {
                    form.submit();
                });
        });
    });

    // Hitung estimasi ongkir dan total checkout secara real-time (server tetap menghitung ulang)
    var subtotalEl = document.getElementById('coSubtotal');
    if (subtotalEl) {
        var subtotal = parseInt(subtotalEl.dataset.value || '0', 10);
        var storeCount = parseInt(subtotalEl.dataset.stores || '1', 10);
        var shipEl = document.getElementById('coShipping');
        var totalEl = document.getElementById('coTotal');
        var formatRp = function (n) {
            return 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        };
        document.querySelectorAll('input[name="shipping_method"]').forEach(function (radio) {
            radio.addEventListener('change', function () {
                var cost = parseInt(radio.dataset.cost || '0', 10) * storeCount;
                if (shipEl) shipEl.textContent = cost === 0 ? 'Gratis' : formatRp(cost);
                if (totalEl) totalEl.textContent = formatRp(subtotal + cost);
            });
        });
    }

    // Auto-dismiss success alert
    setTimeout(function () {
        document.querySelectorAll('.alert-auto').forEach(function (a) {
            a.classList.remove('show');
            setTimeout(function () { a.remove(); }, 250);
        });
    }, 5500);
});
