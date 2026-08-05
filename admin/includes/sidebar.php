<?php
// admin/includes/sidebar.php
// Expects: $active_page (string matching page filename, e.g. 'orders-management.php')
//          $pending_orders, $pending_bookings (integers)
$active_page     = $active_page     ?? basename($_SERVER['PHP_SELF']);
$pending_orders  = $pending_orders  ?? 0;
$pending_bookings = $pending_bookings ?? 0;
?>
<div class="admin-mobile-toggle" id="adminMobileToggle" aria-label="Toggle menu"><i class="fa-solid fa-bars"></i></div>
<div class="admin-sidebar-overlay" id="adminSidebarOverlay"></div>

<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <div class="sidebar-brand-icon"><img src="../assets/images/logo.png" alt="Adehye Catering Logo"></div>
        <div class="sidebar-brand-text">
            <strong>Adehye Admin</strong>
            <span>Catering Portal</span>
        </div>
    </div>

    <div class="sidebar-section">
        <p class="sidebar-section-label">Main</p>
        <ul class="sidebar-nav">
            <li><a href="dashboard.php" class="<?= $active_page === 'dashboard.php' ? 'active' : '' ?>"><i class="fa-solid fa-chart-pie"></i> Dashboard</a></li>
            <li><a href="menu-management.php" class="<?= $active_page === 'menu-management.php' ? 'active' : '' ?>"><i class="fa-solid fa-utensils"></i> Menu Items</a></li>
            <li>
                <a href="orders-management.php" class="<?= $active_page === 'orders-management.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-receipt"></i> Food Orders
                    <?php if ($pending_orders > 0): ?><span class="nav-badge"><?= $pending_orders ?></span><?php endif; ?>
                </a>
            </li>
            <li>
                <a href="bookings-management.php" class="<?= $active_page === 'bookings-management.php' ? 'active' : '' ?>">
                    <i class="fa-solid fa-calendar-check"></i> Catering Bookings
                    <?php if ($pending_bookings > 0): ?><span class="nav-badge"><?= $pending_bookings ?></span><?php endif; ?>
                </a>
            </li>
            <li><a href="enquiries-management.php" class="<?= $active_page === 'enquiries-management.php' ? 'active' : '' ?>"><i class="fa-solid fa-envelope"></i> Enquiries</a></li>
            <li><a href="users-management.php" class="<?= $active_page === 'users-management.php' ? 'active' : '' ?>"><i class="fa-solid fa-users"></i> Staff Users</a></li>
        </ul>
    </div>

    <div class="sidebar-section">
        <p class="sidebar-section-label">System</p>
        <ul class="sidebar-nav">
            <li><a href="settings.php" class="<?= $active_page === 'settings.php' ? 'active' : '' ?>"><i class="fa-solid fa-gear"></i> Settings</a></li>
            <li><a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i> View Website</a></li>
            <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        </ul>
    </div>

    <div class="sidebar-footer">
        <div class="sidebar-footer-avatar">
            <?php $__sidebar_avatar = isset($pdo) ? get_admin_profile_image($pdo) : null; ?>
            <?php if ($__sidebar_avatar): ?>
                <img src="../assets/images/<?= htmlspecialchars($__sidebar_avatar) ?>" alt="Profile" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
            <?php else: ?>
                <i class="fa-solid fa-user"></i>
            <?php endif; ?>
        </div>
        <div class="sidebar-footer-info">
            <strong><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></strong>
            <span><span class="online-dot"></span><?= htmlspecialchars(ucwords(str_replace('_', ' ', $_SESSION['user_role'] ?? 'admin'))) ?></span>
        </div>
    </div>
</aside>
