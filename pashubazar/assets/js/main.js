/* ============================================================
   PashuBazar — Main JavaScript
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

    // ── Image Upload Preview ────────────────────────────────
    const imgInput = document.getElementById('imageInput');
    const imgPreview = document.getElementById('imgPreview');
    if (imgInput && imgPreview) {
        imgInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    imgPreview.src = e.target.result;
                    imgPreview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    }

    // ── Form Validation: Add/Edit Livestock ────────────────
    const livestockForm = document.getElementById('livestockForm');
    if (livestockForm) {
        livestockForm.addEventListener('submit', function (e) {
            let valid = true;
            const required = livestockForm.querySelectorAll('[required]');
            required.forEach(function (field) {
                if (!field.value.trim()) {
                    field.classList.add('is-invalid');
                    valid = false;
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            // Price/Weight must be positive numbers
            const price  = document.getElementById('price');
            const weight = document.getElementById('weight');
            if (price && parseFloat(price.value) <= 0) {
                price.classList.add('is-invalid'); valid = false;
            }
            if (weight && parseFloat(weight.value) <= 0) {
                weight.classList.add('is-invalid'); valid = false;
            }
            if (!valid) {
                e.preventDefault();
                showToast('Please fill all required fields correctly.', 'danger');
            }
        });
    }

    // ── Auth Form Validation ────────────────────────────────
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function (e) {
            const pwd  = document.getElementById('password').value;
            const cpwd = document.getElementById('confirm_password').value;
            if (pwd !== cpwd) {
                e.preventDefault();
                document.getElementById('confirm_password').classList.add('is-invalid');
                showToast('Passwords do not match!', 'danger');
            }
            if (pwd.length < 6) {
                e.preventDefault();
                document.getElementById('password').classList.add('is-invalid');
                showToast('Password must be at least 6 characters.', 'danger');
            }
        });
    }

    // ── Remove is-invalid on input ──────────────────────────
    document.querySelectorAll('.form-control, .form-select').forEach(function (el) {
        el.addEventListener('input', function () {
            this.classList.remove('is-invalid');
        });
    });

    // ── Price Range Slider ──────────────────────────────────
    const priceSlider = document.getElementById('priceRange');
    const priceDisplay = document.getElementById('priceDisplay');
    if (priceSlider && priceDisplay) {
        priceSlider.addEventListener('input', function () {
            priceDisplay.textContent = '৳ ' + parseInt(this.value).toLocaleString();
        });
    }

    // ── Confirm Delete ──────────────────────────────────────
    document.querySelectorAll('.btn-confirm-delete').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (!confirm('Are you sure you want to delete this? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });

    // ── Confirm Block/Unblock User ──────────────────────────
    document.querySelectorAll('.btn-confirm-block').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            if (!confirm('Toggle block status for this user?')) {
                e.preventDefault();
            }
        });
    });

    // ── Auto-dismiss alerts after 4s ────────────────────────
    document.querySelectorAll('.alert-dismissible').forEach(function (alert) {
        setTimeout(function () {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 4000);
    });

    // ── Toast Notification Helper ───────────────────────────
    function showToast(message, type = 'success') {
        const container = document.getElementById('toastContainer') || createToastContainer();
        const id = 'toast_' + Date.now();
        const html = `
        <div id="${id}" class="toast align-items-center text-white bg-${type} border-0" role="alert">
            <div class="d-flex">
                <div class="toast-body">${message}</div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>`;
        container.insertAdjacentHTML('beforeend', html);
        const toastEl = document.getElementById(id);
        const toast = new bootstrap.Toast(toastEl, { delay: 3500 });
        toast.show();
        toastEl.addEventListener('hidden.bs.toast', () => toastEl.remove());
    }

    function createToastContainer() {
        const div = document.createElement('div');
        div.id = 'toastContainer';
        div.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        div.style.zIndex = 9999;
        document.body.appendChild(div);
        return div;
    }
    window.showToast = showToast;

    // ── Animate cards on scroll ──────────────────────────────
    if ('IntersectionObserver' in window) {
        const cards = document.querySelectorAll('.livestock-card, .stat-card, .category-card');
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in-up');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        cards.forEach(card => observer.observe(card));
    }
});
