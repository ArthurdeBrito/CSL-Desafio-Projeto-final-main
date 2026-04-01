// =============================================
// ESPORTS NEWS - Main JavaScript
// Theme Toggle, Mobile Menu, Interactions
// =============================================

document.addEventListener('DOMContentLoaded', function () {

    // ===== THEME TOGGLE (Dark/Light Mode) =====
    const themeToggle = document.getElementById('themeToggle');
    const themeIcon = document.getElementById('themeIcon');
    const html = document.documentElement;

    // Load saved theme
    const savedTheme = localStorage.getItem('esportsnews-theme') || 'dark';
    html.setAttribute('data-theme', savedTheme);
    updateThemeIcon(savedTheme);

    if (themeToggle) {
        themeToggle.addEventListener('click', function () {
            const current = html.getAttribute('data-theme');
            const next = current === 'dark' ? 'light' : 'dark';
            html.setAttribute('data-theme', next);
            localStorage.setItem('esportsnews-theme', next);
            updateThemeIcon(next);
        });
    }

    function updateThemeIcon(theme) {
        if (!themeIcon) return;
        if (theme === 'dark') {
            themeIcon.className = 'fas fa-moon';
        } else {
            themeIcon.className = 'fas fa-sun';
        }
    }

    // ===== MOBILE MENU =====
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mainNav = document.getElementById('mainNav');

    if (mobileMenuBtn && mainNav) {
        mobileMenuBtn.addEventListener('click', function () {
            mainNav.classList.toggle('active');
            const icon = this.querySelector('i');
            if (mainNav.classList.contains('active')) {
                icon.className = 'fas fa-times';
            } else {
                icon.className = 'fas fa-bars';
            }
        });
    }

    // ===== ADMIN SIDEBAR TOGGLE =====
    const adminMenuBtn = document.getElementById('adminMenuBtn');
    const adminSidebar = document.getElementById('adminSidebar');

    if (adminMenuBtn && adminSidebar) {
        adminMenuBtn.addEventListener('click', function () {
            adminSidebar.classList.toggle('active');
        });

        // Close sidebar on click outside (mobile)
        document.addEventListener('click', function (e) {
            if (window.innerWidth <= 768 &&
                adminSidebar.classList.contains('active') &&
                !adminSidebar.contains(e.target) &&
                !adminMenuBtn.contains(e.target)) {
                adminSidebar.classList.remove('active');
            }
        });
    }

    // ===== SMOOTH SCROLL FOR ANCHORS =====
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });

    // ===== AUTO-HIDE ALERTS =====
    document.querySelectorAll('.alert-success').forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(function () { alert.remove(); }, 500);
        }, 4000);
    });

});
