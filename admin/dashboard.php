<?php
// admin/dashboard.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

try {
    // 1. Analytics Totals
    $stmtRev = $pdo->query("SELECT SUM(total_amount) AS revenue FROM orders WHERE status != 'cancelled'");
    $total_revenue = $stmtRev->fetch()['revenue'] ?? 0.00;

    $stmtOrders = $pdo->query("SELECT COUNT(*) AS total, SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending FROM orders");
    $orders_data = $stmtOrders->fetch();
    $total_orders = $orders_data['total'] ?? 0;
    $pending_orders = $orders_data['pending'] ?? 0;

    $stmtBookings = $pdo->query("SELECT COUNT(*) AS total, SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending FROM catering_bookings");
    $bookings_data = $stmtBookings->fetch();
    $total_bookings = $bookings_data['total'] ?? 0;
    $pending_bookings = $bookings_data['pending'] ?? 0;

    $total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() ?? 0;
    $total_items = $pdo->query("SELECT COUNT(*) FROM menu_items")->fetchColumn() ?? 0;

    // 2. Recent Orders
    $recent_orders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll();

    // 3. Chart Metrics
    $chartQuery = $pdo->query("
        SELECT 
            DATE_FORMAT(created_at, '%b %Y') AS month_label,
            SUM(total_amount) AS revenue,
            COUNT(order_id) AS order_count
        FROM orders 
        WHERE status != 'cancelled'
        GROUP BY YEAR(created_at), MONTH(created_at)
        ORDER BY created_at ASC LIMIT 6
    ");
    $chartRows = $chartQuery->fetchAll();

    $months = []; $revData = []; $ordData = [];
    foreach ($chartRows as $r) {
        $months[] = $r['month_label'];
        $revData[] = (float)$r['revenue'];
        $ordData[] = (int)$r['order_count'];
    }
    if (empty($months)) {
        $months = ['Jul 2026'];
        $revData = [(float)$total_revenue];
        $ordData = [(int)$total_orders];
    }
} catch (PDOException $e) {
    $total_revenue = $total_orders = $pending_orders = $total_bookings = $pending_bookings = $total_users = $total_items = 0;
    $recent_orders = [];
    $months = ['Jul 2026']; $revData = [0]; $ordData = [0];
}

$total_notifications = $pending_orders + $pending_bookings;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard – Adehye Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<div class="admin-mobile-toggle" id="adminMobileToggle" aria-label="Toggle menu"><i class="fa-solid fa-bars"></i></div>
<div class="admin-sidebar-overlay" id="adminSidebarOverlay"></div>

<div class="admin-layout">

    <!-- Sidebar -->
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
                <li><a href="dashboard.php" class="active"><i class="fa-solid fa-chart-pie"></i> Dashboard</a></li>
                <li><a href="menu-management.php"><i class="fa-solid fa-utensils"></i> Menu Items</a></li>
                <li>
                    <a href="orders-management.php">
                        <i class="fa-solid fa-receipt"></i> Food Orders
                        <?php if ($pending_orders > 0): ?><span class="nav-badge"><?= $pending_orders ?></span><?php endif; ?>
                    </a>
                </li>
                <li>
                    <a href="bookings-management.php">
                        <i class="fa-solid fa-calendar-check"></i> Catering Bookings
                        <?php if ($pending_bookings > 0): ?><span class="nav-badge"><?= $pending_bookings ?></span><?php endif; ?>
                    </a>
                </li>
                <li><a href="enquiries-management.php"><i class="fa-solid fa-envelope"></i> Enquiries</a></li>
                <li><a href="users-management.php"><i class="fa-solid fa-users"></i> Staff Users</a></li>
            </ul>
        </div>

        <div class="sidebar-section">
            <p class="sidebar-section-label">System</p>
            <ul class="sidebar-nav">
                <li><a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i> View Website</a></li>
                <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
            </ul>
        </div>

        <div class="sidebar-footer">
            <div class="sidebar-footer-avatar"><i class="fa-solid fa-user"></i></div>
            <div class="sidebar-footer-info">
                <strong><?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?></strong>
                <span><span class="online-dot"></span><?= htmlspecialchars(ucwords(str_replace('_', ' ', $_SESSION['user_role'] ?? 'admin'))) ?></span>
            </div>
        </div>
    </aside>

    <!-- Main -->
    <div class="admin-main">

        <!-- Top Bar -->
        <header class="admin-topbar">
            <div class="topbar-left">
                <div>
                    <h1>Welcome back, <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?> 👋</h1>
                    <p>Here's what's happening with Adehye Catering today.</p>
                </div>
            </div>
            <div class="topbar-right">
                <?php require __DIR__ . '/includes/topbar-right.php'; ?>
            </div>
        </header>

        <!-- Content -->
        <main class="admin-content">
            <?php display_flash_message(); ?>

            <!-- KPI Grid -->
            <div class="kpi-grid">
                <div class="kpi-card">
                    <div class="kpi-info">
                        <h4>Total Revenue</h4>
                        <div class="kpi-value"><?= format_currency($total_revenue) ?></div>
                        <div class="kpi-sub"><span class="badge badge-success"><i class="fa-solid fa-arrow-up"></i> Live Data</span></div>
                    </div>
                    <div class="kpi-icon-box"><i class="fa-solid fa-sack-dollar"></i></div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-info">
                        <h4>Food Orders</h4>
                        <div class="kpi-value"><?= number_format($total_orders) ?></div>
                        <div class="kpi-sub"><span class="badge badge-warning"><?= $pending_orders ?> Pending</span></div>
                    </div>
                    <div class="kpi-icon-box"><i class="fa-solid fa-bowl-food"></i></div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-info">
                        <h4>Catering Events</h4>
                        <div class="kpi-value"><?= number_format($total_bookings) ?></div>
                        <div class="kpi-sub"><span class="badge badge-warning"><?= $pending_bookings ?> Pending</span></div>
                    </div>
                    <div class="kpi-icon-box"><i class="fa-solid fa-calendar-days"></i></div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-info">
                        <h4>Menu Items</h4>
                        <div class="kpi-value"><?= number_format($total_items) ?></div>
                        <div class="kpi-sub"><span class="badge badge-success">Available Dishes</span></div>
                    </div>
                    <div class="kpi-icon-box"><i class="fa-solid fa-utensils"></i></div>
                </div>
                <div class="kpi-card">
                    <div class="kpi-info">
                        <h4>Staff Accounts</h4>
                        <div class="kpi-value"><?= number_format($total_users) ?></div>
                        <div class="kpi-sub"><span class="badge badge-info">System Admins</span></div>
                    </div>
                    <div class="kpi-icon-box"><i class="fa-solid fa-users"></i></div>
                </div>
            </div>

            <!-- Chart -->
            <div class="glass-card mb-3">
                <div class="panel-header">
                    <span class="panel-title"><i class="fa-solid fa-chart-column"></i> Revenue & Orders Overview</span>
                    <span class="text-muted text-sm">Last 6 Months</span>
                </div>
                <div style="height: 280px;">
                    <canvas id="multiBarChart"></canvas>
                </div>
            </div>

            <!-- Recent Orders Table -->
            <div class="glass-card">
                <div class="panel-header">
                    <span class="panel-title"><i class="fa-solid fa-clock-rotate-left"></i> Recent Orders</span>
                    <a href="orders-management.php" class="panel-action">View All</a>
                </div>
                <div class="table-responsive">
                    <table class="glass-table">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>Customer</th>
                                <th>Phone</th>
                                <th>Total Amount</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recent_orders)): ?>
                                <?php foreach ($recent_orders as $ord): ?>
                                    <tr>
                                        <td><strong>#<?= $ord['order_id'] ?></strong></td>
                                        <td><?= htmlspecialchars($ord['customer_name']) ?></td>
                                        <td><?= htmlspecialchars($ord['customer_phone']) ?></td>
                                        <td><?= format_currency($ord['total_amount']) ?></td>
                                        <?php
                                            $badge_map = [
                                                'pending'          => 'pending',
                                                'confirmed'        => 'confirmed',
                                                'out_for_delivery' => 'confirmed',
                                                'completed'        => 'completed',
                                                'cancelled'        => 'cancelled',
                                            ];
                                            $badge_class = $badge_map[$ord['status']] ?? 'pending';
                                            $status_label = ucwords(str_replace('_', ' ', $ord['status']));
                                        ?>
                                        <td>
                                            <span class="badge badge-<?= $badge_class ?>">
                                                <?= htmlspecialchars($status_label) ?>
                                            </span>
                                        </td>
                                        <td class="text-muted"><?= date('M d, Y – h:i A', strtotime($ord['created_at'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr><td colspan="6" style="text-align:center; color:var(--text-muted); padding:2rem;">No orders recorded yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>

<script>
// Chart
const ctx = document.getElementById('multiBarChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [
            {
                label: 'Revenue (GHS)',
                data: <?= json_encode($revData) ?>,
                backgroundColor: 'rgba(200, 146, 42, 0.75)',
                borderColor: 'rgba(200, 146, 42, 1)',
                borderWidth: 1,
                borderRadius: 6,
                borderSkipped: false,
            },
            {
                label: 'Orders',
                data: <?= json_encode($ordData) ?>,
                backgroundColor: 'rgba(200, 146, 42, 0.25)',
                borderColor: 'rgba(200, 146, 42, 0.5)',
                borderWidth: 1,
                borderRadius: 6,
                borderSkipped: false,
            }
        ]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { labels: { color: '#6b5b45', font: { family: 'Inter', size: 12 } } }
        },
        scales: {
            x: {
                ticks: { color: '#6b5b45', font: { family: 'Inter', size: 11 } },
                grid: { color: 'rgba(120,88,30,0.08)' }
            },
            y: {
                beginAtZero: true,
                ticks: { color: '#6b5b45', font: { family: 'Inter', size: 11 } },
                grid: { color: 'rgba(120,88,30,0.08)' }
            }
        }
    }
});
</script>

<script src="../assets/js/admin.js"></script>
</body>
</html>