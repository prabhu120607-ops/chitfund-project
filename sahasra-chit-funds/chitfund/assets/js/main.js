// ============================================
// Sahasra Chit Funds - Main JavaScript
// ============================================

document.addEventListener('DOMContentLoaded', function () {

    // ---- Mobile sidebar toggle ----
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.admin-sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            if (overlay) overlay.classList.toggle('active');
        });
    }

    if (overlay) {
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        });
    }

    // ---- Auto-dismiss alerts after 5 seconds ----
    const alerts = document.querySelectorAll('.alert-custom[data-dismiss]');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-8px)';
            alert.style.transition = 'all 0.4s';
            setTimeout(() => alert.remove(), 400);
        }, 5000);
    });

    // ---- Confirm delete dialogs ----
    const deleteForms = document.querySelectorAll('.form-delete');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function (e) {
            const name = this.dataset.name || 'this record';
            if (!confirm(`Are you sure you want to delete ${name}? This action cannot be undone.`)) {
                e.preventDefault();
            }
        });
    });

    // ---- Table row search/filter ----
    const tableSearch = document.getElementById('tableSearch');
    if (tableSearch) {
        tableSearch.addEventListener('input', function () {
            const query = this.value.toLowerCase();
            const rows = document.querySelectorAll('.searchable-table tbody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(query) ? '' : 'none';
            });
        });
    }

    // ---- Phone number formatting (Indian) ----
    const phoneInputs = document.querySelectorAll('input[type="tel"]');
    phoneInputs.forEach(input => {
        input.addEventListener('input', function () {
            this.value = this.value.replace(/[^0-9+]/g, '').slice(0, 13);
        });
    });

    // ---- Smooth scroll for anchor links ----
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ---- Navbar scroll effect (public pages) ----
    const navbar = document.querySelector('.navbar-sahasra');
    if (navbar && document.querySelector('.hero-section')) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 60) {
                navbar.style.background = 'rgba(15,45,94,0.97)';
                navbar.style.backdropFilter = 'blur(12px)';
            } else {
                navbar.style.background = 'var(--primary)';
                navbar.style.backdropFilter = 'none';
            }
        });
    }

    // ---- Payment status quick-toggle ----
    document.querySelectorAll('.toggle-payment').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const form = this.closest('form');
            if (form) form.submit();
        });
    });

    // ---- Counter animation for stat cards ----
    const statValues = document.querySelectorAll('.stat-value[data-count]');
    const observerOptions = { threshold: 0.5 };
    const countObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCount(entry.target);
                countObserver.unobserve(entry.target);
            }
        });
    }, observerOptions);

    statValues.forEach(el => countObserver.observe(el));

    function animateCount(el) {
        const target = parseInt(el.dataset.count) || 0;
        const duration = 1000;
        const prefix = el.dataset.prefix || '';
        const suffix = el.dataset.suffix || '';
        let start = 0;
        const step = target / (duration / 16);
        const timer = setInterval(() => {
            start += step;
            if (start >= target) {
                start = target;
                clearInterval(timer);
            }
            el.textContent = prefix + Math.floor(start).toLocaleString('en-IN') + suffix;
        }, 16);
    }

    // ---- Contact form validation ----
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            const phone = this.querySelector('input[name="phone"]').value;
            if (phone && !/^[6-9]\d{9}$/.test(phone)) {
                e.preventDefault();
                alert('Please enter a valid 10-digit Indian mobile number.');
                return;
            }
        });
    }
});
