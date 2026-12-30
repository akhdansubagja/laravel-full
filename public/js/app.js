(function () {
    'use strict';

    // Sidebar toggle (mobile)
    var sidebar = document.getElementById('sidebar');
    var backdrop = document.getElementById('sidebarBackdrop');
    var openBtn = document.getElementById('sidebarOpen');
    var closeBtn = document.getElementById('sidebarClose');

    function setSidebarOpen(isOpen) {
        if (!sidebar || !backdrop) return;
        sidebar.classList.toggle('is-open', isOpen);
        backdrop.classList.toggle('is-open', isOpen);
    }

    if (openBtn) openBtn.addEventListener('click', function () { setSidebarOpen(true); });
    if (closeBtn) closeBtn.addEventListener('click', function () { setSidebarOpen(false); });
    if (backdrop) backdrop.addEventListener('click', function () { setSidebarOpen(false); });

    // Dismiss flash alerts
    document.querySelectorAll('.alert').forEach(function (alertEl) {
        var btn = alertEl.querySelector('.alert-close');
        if (btn) {
            btn.addEventListener('click', function () {
                alertEl.remove();
            });
        }
        var delay = parseInt(alertEl.getAttribute('data-auto-dismiss') || '0', 10);
        if (delay > 0) {
            setTimeout(function () {
                alertEl.style.opacity = '0';
                setTimeout(function () {
                    if (alertEl.parentNode) alertEl.parentNode.removeChild(alertEl);
                }, 260);
            }, delay);
        }
    });

    // Modal konfirmasi hapus
    var modal = document.getElementById('deleteModal');
    var modalMsg = document.getElementById('deleteModalMessage');
    var modalConfirm = document.getElementById('deleteModalConfirm');
    var modalCancel = document.getElementById('deleteModalCancel');
    var modalClose = document.getElementById('deleteModalClose');
    var pendingForm = null;

    function closeModal() {
        if (!modal) return;
        modal.hidden = true;
        pendingForm = null;
    }

    document.addEventListener('submit', function (event) {
        var form = event.target;
        if (!form || !form.getAttribute) return;
        var message = form.getAttribute('data-confirm-delete');
        if (!message || form.getAttribute('data-confirmed') === 'true') return;

        event.preventDefault();
        if (!modal || !modalMsg) {
            if (window.confirm(message)) {
                form.setAttribute('data-confirmed', 'true');
                form.submit();
            }
            return;
        }

        pendingForm = form;
        modalMsg.textContent = message;
        modal.hidden = false;
        if (modalConfirm) modalConfirm.focus();
    });

    if (modalConfirm) {
        modalConfirm.addEventListener('click', function () {
            if (!pendingForm) return;
            var target = pendingForm;
            closeModal();
            target.setAttribute('data-confirmed', 'true');
            target.submit();
        });
    }
    if (modalCancel) modalCancel.addEventListener('click', closeModal);
    if (modalClose) modalClose.addEventListener('click', closeModal);
    if (modal) {
        modal.addEventListener('click', function (e) {
            if (e.target === modal) closeModal();
        });
    }
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && modal && !modal.hidden) closeModal();
    });

    // Live preview total nilai di form tambah/edit aset
    var qtyInput = document.getElementById('quantity');
    var priceInput = document.getElementById('unit_price');
    var totalPreview = document.getElementById('totalPreview');

    function parsePrice(raw) {
        var s = String(raw || '').replace(/Rp|rp|\s/g, '');
        if (s.indexOf(',') !== -1 && s.indexOf('.') !== -1) {
            s = s.replace(/\./g, '').replace(',', '.');
        } else if (/^\d{1,3}(\.\d{3})+$/.test(s)) {
            s = s.replace(/\./g, '');
        } else if (s.indexOf(',') !== -1) {
            s = s.replace(',', '.');
        }
        var num = parseFloat(s);
        return isNaN(num) || num < 0 ? 0 : num;
    }

    function updateTotalPreview() {
        if (!qtyInput || !priceInput || !totalPreview) return;
        var qty = Math.max(0, parseInt(qtyInput.value, 10) || 0);
        var total = Math.round(qty * parsePrice(priceInput.value));
        totalPreview.textContent = 'Perkiraan total: Rp ' + total.toLocaleString('id-ID');
    }

    if (qtyInput && priceInput && totalPreview) {
        qtyInput.addEventListener('input', updateTotalPreview);
        priceInput.addEventListener('input', updateTotalPreview);
        updateTotalPreview();
    }

    // Auto-suggest kode aset saat kategori diganti di form create
    var categorySelect = document.getElementById('category_id');
    var codeInput = document.getElementById('asset_code');
    if (categorySelect && codeInput && codeInput.getAttribute('data-suggested-codes')) {
        var codes = {};
        try {
            codes = JSON.parse(codeInput.getAttribute('data-suggested-codes'));
        } catch (err) {
            codes = {};
        }
        var userEditedCode = false;
        codeInput.addEventListener('input', function () { userEditedCode = true; });
        categorySelect.addEventListener('change', function () {
            if (!userEditedCode && codes[categorySelect.value]) {
                codeInput.value = codes[categorySelect.value];
            }
        });
    }
})();
