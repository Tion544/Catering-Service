<?php
// admin/includes/topbar-right.php
// Expects $pdo to already be available in scope.
$__notif = get_admin_notifications($pdo);
$__avatar = get_admin_profile_image($pdo);
?>
<div class="notif-wrapper">
    <button class="topbar-icon-btn" id="notifToggleBtn" onclick="toggleNotifDropdown(event)" aria-label="Notifications">
        <i class="fa-solid fa-bell"></i>
    </button>
    <?php if ($__notif['total'] > 0): ?>
        <span class="topbar-notif-count"><?= $__notif['total'] ?></span>
    <?php endif; ?>
    <div class="notif-dropdown" id="notifDropdown">
        <div class="notif-dropdown-header">Notifications (<?= $__notif['total'] ?>)</div>
        <?php if ($__notif['pending_orders'] > 0): ?>
            <a href="orders-management.php" class="notif-item">
                <span><i class="fa-solid fa-receipt"></i> <?= $__notif['pending_orders'] ?> Pending Order(s)</span>
                <i class="fa-solid fa-chevron-right" style="font-size:0.65rem;"></i>
            </a>
        <?php endif; ?>
        <?php if ($__notif['pending_bookings'] > 0): ?>
            <a href="bookings-management.php" class="notif-item">
                <span><i class="fa-solid fa-calendar-days"></i> <?= $__notif['pending_bookings'] ?> Pending Booking(s)</span>
                <i class="fa-solid fa-chevron-right" style="font-size:0.65rem;"></i>
            </a>
        <?php endif; ?>
        <?php if ($__notif['total'] === 0): ?>
            <div class="notif-item" style="justify-content:center; color:var(--text-muted);">All caught up!</div>
        <?php endif; ?>
    </div>
</div>

<div class="topbar-user" id="userMenuToggleBtn" onclick="toggleUserDropdown(event)">
    <div class="topbar-user-avatar">
        <?php if ($__avatar): ?>
            <img src="../assets/images/<?= htmlspecialchars($__avatar) ?>" alt="Profile" style="width:100%; height:100%; object-fit:cover; border-radius:50%;">
        <?php else: ?>
            <i class="fa-solid fa-user" style="font-size:0.7rem;"></i>
        <?php endif; ?>
    </div>
    <span><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></span>
    <i class="fa-solid fa-chevron-down" style="font-size:0.65rem; color:var(--text-muted);"></i>

    <div class="notif-dropdown" id="userDropdown" style="right:0; width:190px;">
        <a href="settings.php" class="notif-item">
            <span><i class="fa-solid fa-gear"></i> Settings</span>
        </a>
        <a href="logout.php" class="notif-item">
            <span><i class="fa-solid fa-right-from-bracket"></i> Sign Out</span>
        </a>
    </div>
</div>
