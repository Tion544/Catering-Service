// assets/js/main.js
// Adehye Catering Services — front-end behaviour
// 1. Mobile hamburger nav toggle
// 2. Hero image carousel rotation
// 3. "Water" hover shine effect (cursor-tracking radial highlight)
// 4. Off-canvas sidebar toggle for the glass-themed admin pages
//    (Menu Items / Staff Users), which share the public site's CSS.

document.addEventListener('DOMContentLoaded', function () {

    /* ---------- 1. Mobile nav toggle ---------- */
    var navToggleBtn = document.getElementById('navToggleBtn');
    var navLinks = document.getElementById('navLinks');

    if (navToggleBtn && navLinks) {
        navToggleBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            navLinks.classList.toggle('show');
        });

        // Close the menu when a link inside it is tapped
        navLinks.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                navLinks.classList.remove('show');
            });
        });

        // Close when tapping outside the menu
        document.addEventListener('click', function (e) {
            if (navLinks.classList.contains('show') &&
                !navLinks.contains(e.target) &&
                e.target !== navToggleBtn &&
                !navToggleBtn.contains(e.target)) {
                navLinks.classList.remove('show');
            }
        });
    }

    /* ---------- 2. Floating image carousels (hero, about, etc.) ---------- */
    document.querySelectorAll('.hero-carousel, .floating-carousel').forEach(function (carousel) {
        var slides = carousel.querySelectorAll('.floating-carousel-img');
        if (slides.length > 1) {
            var current = 0;
            setInterval(function () {
                slides[current].classList.remove('active');
                current = (current + 1) % slides.length;
                slides[current].classList.add('active');
            }, 3500);
        }
    });

    /* ---------- 3. Water hover shine effect ---------- */
    var waterSelectors = [
        '.btn-primary', '.nav-links a', '.sidebar-menu a', '.sidebar-nav a',
        '.glass-card', '.menu-card', '.stat-card', '.kpi-card',
        '.feature-icon', '.topbar-icon-btn', '.topbar-user'
    ].join(',');

    document.querySelectorAll(waterSelectors).forEach(function (el) {
        el.addEventListener('mousemove', function (e) {
            var rect = el.getBoundingClientRect();
            var x = ((e.clientX - rect.left) / rect.width) * 100;
            var y = ((e.clientY - rect.top) / rect.height) * 100;
            el.style.setProperty('--mx', x + '%');
            el.style.setProperty('--my', y + '%');
        });
    });

    /* ---------- 4. Off-canvas sidebar toggle (Menu Items / Staff Users admin pages) ---------- */
    var adminPageToggle = document.getElementById('adminPageToggle');
    var adminPageSidebar = document.getElementById('adminPageSidebar');
    var sidebarOverlay = document.getElementById('sidebarOverlay');

    function closeAdminPageSidebar() {
        if (adminPageSidebar) adminPageSidebar.classList.remove('sidebar-open');
        if (sidebarOverlay) sidebarOverlay.classList.remove('show');
    }

    if (adminPageToggle && adminPageSidebar) {
        adminPageToggle.addEventListener('click', function (e) {
            e.stopPropagation();
            adminPageSidebar.classList.toggle('sidebar-open');
            if (sidebarOverlay) sidebarOverlay.classList.toggle('show');
        });

        if (sidebarOverlay) {
            sidebarOverlay.addEventListener('click', closeAdminPageSidebar);
        }

        adminPageSidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeAdminPageSidebar);
        });
    }

});
