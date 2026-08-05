<?php
// admin/orders-management.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_status'])) {
        $order_id = (int)$_POST['order_id'];
        $status   = sanitize_input($_POST['status']);
        $stmt = $pdo->prepare("UPDATE orders SET status = :status WHERE order_id = :id");
        $stmt->execute(['status' => $status, 'id' => $order_id]);
        set_flash_message('success', "Order #$order_id status updated to $status.");
    } elseif (isset($_POST['delete_order'])) {
        $order_id = (int)$_POST['order_id'];
        $stmt = $pdo->prepare("DELETE FROM orders WHERE order_id = :id");
        $stmt->execute(['id' => $order_id]);
        set_flash_message('success', "Order #$order_id has been deleted.");
    }
    header("Location: orders-management.php");
    exit();
}

try {
    $stmt = $pdo->query("SELECT o.*, GROUP_CONCAT(CONCAT(mi.name, ' (x', oi.quantity, ')') SEPARATOR ', ') AS item_details 
                        FROM orders o 
                        LEFT JOIN order_items oi ON o.order_id = oi.order_id 
                        LEFT JOIN menu_items mi ON oi.item_id = mi.item_id 
                        GROUP BY o.order_id 
                        ORDER BY o.created_at DESC");
    $orders = $stmt->fetchAll();
    $pending_orders = count(array_filter($orders, fn($o) => $o['status'] === 'pending'));
} catch (PDOException $e) {
    $orders = [];
    $pending_orders = 0;
}
$pending_bookings = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food Orders – Adehye Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="admin-layout">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="topbar-left">
                <h1>Food Orders</h1>
                <p>Manage and update incoming food order statuses.</p>
            </div>
            <div class="topbar-right">
                <a href="dashboard.php" class="topbar-icon-btn" title="Dashboard"><i class="fa-solid fa-chart-pie"></i></a>
                <?php require __DIR__ . '/includes/topbar-right.php'; ?>
            </div>
        </header>

        <main class="admin-content">
            <?php display_flash_message(); ?>

            <div class="glass-card">
                <div class="panel-header">
                    <span class="panel-title"><i class="fa-solid fa-receipt"></i> All Food Orders</span>
                    <span class="badge badge-warning"><?= $pending_orders ?> Pending</span>
                </div>

                <div style="display:flex; gap:1rem; flex-wrap:wrap; margin-bottom:1rem;">
                    <div style="position:relative; flex:1; min-width:200px;">
                        <i class="fa-solid fa-magnifying-glass" style="position:absolute; left:0.9rem; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:0.85rem;"></i>
                        <input type="text" id="orderSearchInput" class="form-control" placeholder="Search by customer, phone, or order ID..." style="padding-left:2.2rem;">
                    </div>
                    <select id="orderStatusFilter" class="form-control" style="width:auto; min-width:170px;">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed / Accepted</option>
                        <option value="out_for_delivery">Out for Delivery</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <div class="table-responsive">
                    <table class="glass-table" id="ordersTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Phone</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($orders)): ?>
                                <tr><td colspan="8" style="text-align:center; color:var(--text-muted); padding:2rem;">No food orders recorded yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($orders as $order): ?>
                                    <tr data-status="<?= htmlspecialchars($order['status']) ?>">
                                        <td><strong>#<?= $order['order_id'] ?></strong></td>
                                        <td><?= htmlspecialchars($order['customer_name']) ?></td>
                                        <td class="text-muted"><?= htmlspecialchars($order['customer_phone']) ?></td>
                                        <td style="max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="<?= htmlspecialchars($order['item_details'] ?: 'N/A') ?>"><?= htmlspecialchars($order['item_details'] ?: 'N/A') ?></td>
                                        <td><?= format_currency($order['total_amount']) ?></td>
                                        <td class="text-muted"><?= htmlspecialchars($order['payment_method']) ?></td>
                                        <td>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                                                <input type="hidden" name="update_status" value="1">
                                                <select name="status" onchange="this.form.submit()" class="form-control" style="width:auto; padding:0.3rem 2rem 0.3rem 0.5rem; font-size:0.78rem;">
                                                    <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                                    <option value="confirmed" <?= $order['status'] == 'confirmed' ? 'selected' : '' ?>>Confirmed / Accepted</option>
                                                    <option value="out_for_delivery" <?= $order['status'] == 'out_for_delivery' ? 'selected' : '' ?>>Out for Delivery</option>
                                                    <option value="completed" <?= $order['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                                    <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td>
                                            <form method="POST" onsubmit="return confirm('Delete this order?');" style="display:inline;">
                                                <input type="hidden" name="order_id" value="<?= $order['order_id'] ?>">
                                                <button type="submit" name="delete_order" class="btn-danger"><i class="fa-solid fa-trash"></i> Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</div>
<script src="../assets/js/admin.js"></script>
<script>
    (function () {
        var search = document.getElementById('orderSearchInput');
        var statusFilter = document.getElementById('orderStatusFilter');
        var table = document.getElementById('ordersTable');
        if (!table) return;
        function applyFilters() {
            var q = (search ? search.value : '').trim().toLowerCase();
            var status = statusFilter ? statusFilter.value : '';
            table.querySelectorAll('tbody tr').forEach(function (row) {
                var matchesText = !q || row.textContent.toLowerCase().indexOf(q) !== -1;
                var matchesStatus = !status || row.getAttribute('data-status') === status;
                row.style.display = (matchesText && matchesStatus) ? '' : 'none';
            });
        }
        if (search) search.addEventListener('input', applyFilters);
        if (statusFilter) statusFilter.addEventListener('change', applyFilters);
    })();
</script>
</body>
</html>