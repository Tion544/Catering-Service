<?php
// admin/bookings-management.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_status'])) {
        $booking_id = (int)$_POST['booking_id'];
        $status     = sanitize_input($_POST['status']);
        $stmt = $pdo->prepare("UPDATE catering_bookings SET status = :status WHERE booking_id = :id");
        $stmt->execute(['status' => $status, 'id' => $booking_id]);
        set_flash_message('success', "Booking #$booking_id status updated to $status.");
    } elseif (isset($_POST['delete_booking'])) {
        $booking_id = (int)$_POST['booking_id'];
        $stmt = $pdo->prepare("DELETE FROM catering_bookings WHERE booking_id = :id");
        $stmt->execute(['id' => $booking_id]);
        set_flash_message('success', "Booking #$booking_id deleted.");
    }
    header("Location: bookings-management.php");
    exit();
}

try {
    $stmt = $pdo->query("SELECT * FROM catering_bookings ORDER BY created_at DESC");
    $bookings = $stmt->fetchAll();
    $pending_bookings = count(array_filter($bookings, fn($b) => $b['status'] === 'pending'));
} catch (PDOException $e) {
    $bookings = [];
    $pending_bookings = 0;
}
$pending_orders = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catering Bookings – Adehye Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="admin-layout">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="topbar-left">
                <h1>Catering Bookings</h1>
                <p>View and manage all catering event reservations.</p>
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
                    <span class="panel-title"><i class="fa-solid fa-calendar-check"></i> Catering Event Bookings</span>
                    <span class="badge badge-warning"><?= $pending_bookings ?> Pending</span>
                </div>

                <div style="display:flex; gap:1rem; flex-wrap:wrap; margin-bottom:1rem;">
                    <div style="position:relative; flex:1; min-width:200px;">
                        <i class="fa-solid fa-magnifying-glass" style="position:absolute; left:0.9rem; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:0.85rem;"></i>
                        <input type="text" id="bookingSearchInput" class="form-control" placeholder="Search by customer, phone, or event type..." style="padding-left:2.2rem;">
                    </div>
                    <select id="bookingStatusFilter" class="form-control" style="width:auto; min-width:170px;">
                        <option value="">All Statuses</option>
                        <option value="pending">Pending</option>
                        <option value="confirmed">Confirmed</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>

                <div class="table-responsive">
                    <table class="glass-table" id="bookingsTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Customer</th>
                                <th>Phone</th>
                                <th>Event Type</th>
                                <th>Event Date</th>
                                <th>Guests</th>
                                <th>Notes</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($bookings)): ?>
                                <tr><td colspan="9" style="text-align:center; color:var(--text-muted); padding:2rem;">No catering bookings recorded yet.</td></tr>
                            <?php else: ?>
                                <?php foreach ($bookings as $b): ?>
                                    <tr data-status="<?= htmlspecialchars($b['status']) ?>">
                                        <td><strong>#<?= $b['booking_id'] ?></strong></td>
                                        <td>
                                            <?= htmlspecialchars($b['customer_name']) ?>
                                            <br><small class="text-muted"><?= htmlspecialchars($b['email']) ?></small>
                                        </td>
                                        <td class="text-muted"><?= htmlspecialchars($b['phone']) ?></td>
                                        <td><?= htmlspecialchars($b['event_type']) ?></td>
                                        <td><?= date('M d, Y', strtotime($b['event_date'])) ?></td>
                                        <td><?= $b['guests_count'] ?></td>
                                        <td style="max-width:150px;"><small class="text-muted"><?= htmlspecialchars($b['special_requests'] ?: 'None') ?></small></td>
                                        <td>
                                            <form method="POST" style="display:inline;">
                                                <input type="hidden" name="booking_id" value="<?= $b['booking_id'] ?>">
                                                <input type="hidden" name="update_status" value="1">
                                                <select name="status" onchange="this.form.submit()" class="form-control" style="width:auto; padding:0.3rem 2rem 0.3rem 0.5rem; font-size:0.78rem;">
                                                    <option value="pending"   <?= $b['status'] == 'pending'   ? 'selected' : '' ?>>Pending</option>
                                                    <option value="confirmed" <?= $b['status'] == 'confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                                    <option value="completed" <?= $b['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                                    <option value="cancelled" <?= $b['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                                </select>
                                            </form>
                                        </td>
                                        <td>
                                            <form method="POST" onsubmit="return confirm('Delete this booking?');" style="display:inline;">
                                                <input type="hidden" name="booking_id" value="<?= $b['booking_id'] ?>">
                                                <button type="submit" name="delete_booking" class="btn-danger"><i class="fa-solid fa-trash"></i> Delete</button>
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
        var search = document.getElementById('bookingSearchInput');
        var statusFilter = document.getElementById('bookingStatusFilter');
        var table = document.getElementById('bookingsTable');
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