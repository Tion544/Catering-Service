// assets/js/admin.js
// Adehye Admin — shared behaviour for Dashboard / Food Orders /
// Catering Bookings / Enquiries pages.
// 1. Mobile off-canvas sidebar toggle
// 2. "Water" hover shine effect (cursor-tracking radial highlight)

document.addEventListener('DOMContentLoaded', function () {

    /* ---------- 1. Mobile sidebar toggle ---------- */
    var toggleBtn = document.getElementById('adminMobileToggle');
    var sidebar = document.getElementById('adminSidebar');
    var overlay = document.getElementById('adminSidebarOverlay');

    function closeSidebar() {
        if (sidebar) sidebar.classList.remove('sidebar-open');
        if (overlay) overlay.classList.remove('show');
    }

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            sidebar.classList.toggle('sidebar-open');
            if (overlay) overlay.classList.toggle('show');
        });

        if (overlay) {
            overlay.addEventListener('click', closeSidebar);
        }

        sidebar.querySelectorAll('.sidebar-nav a').forEach(function (link) {
            link.addEventListener('click', closeSidebar);
        });
    }

    /* ---------- 2. Water hover shine effect ---------- */
    var waterSelectors = [
        '.btn-primary', '.btn-danger', '.sidebar-nav a',
        '.glass-card', '.admin-panel', '.kpi-card',
        '.topbar-icon-btn', '.topbar-user'
    ].join(',');

    /* ---------- 3. Notification + user profile dropdowns ---------- */
    window.toggleNotifDropdown = function (e) {
        e.stopPropagation();
        var notif = document.getElementById('notifDropdown');
        var user = document.getElementById('userDropdown');
        if (user) user.classList.remove('show');
        if (notif) notif.classList.toggle('show');
    };

    window.toggleUserDropdown = function (e) {
        e.stopPropagation();
        var notif = document.getElementById('notifDropdown');
        var user = document.getElementById('userDropdown');
        if (notif) notif.classList.remove('show');
        if (user) user.classList.toggle('show');
    };

    document.addEventListener('click', function () {
        var notif = document.getElementById('notifDropdown');
        var user = document.getElementById('userDropdown');
        if (notif) notif.classList.remove('show');
        if (user) user.classList.remove('show');
    });

});
