<?php
// admin/enquiries-management.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_enquiry'])) {
    $enquiry_id = (int)$_POST['enquiry_id'];
    $stmt = $pdo->prepare("DELETE FROM enquiries WHERE enquiry_id = :id");
    $stmt->execute(['id' => $enquiry_id]);
    set_flash_message('success', "Enquiry deleted.");
    header("Location: enquiries-management.php");
    exit();
}

try {
    $stmt = $pdo->query("SELECT * FROM enquiries ORDER BY created_at DESC");
    $enquiries = $stmt->fetchAll();
} catch (PDOException $e) {
    $enquiries = [];
}

$pending_orders   = 0;
$pending_bookings = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enquiries – Adehye Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="admin-layout">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="topbar-left">
                <h1>Customer Enquiries</h1>
                <p>Review and manage messages sent by customers.</p>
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
                    <span class="panel-title"><i class="fa-solid fa-envelope"></i> All Enquiries</span>
                    <span class="text-muted text-sm"><?= count($enquiries) ?> total</span>
                </div>

                <div style="position:relative; max-width:340px; margin-bottom:1rem;">
                    <i class="fa-solid fa-magnifying-glass" style="position:absolute; left:0.9rem; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:0.85rem;"></i>
                    <input type="text" id="enquirySearchInput" class="form-control" placeholder="Search enquiries..." style="padding-left:2.2rem;">
                </div>

                <div class="table-responsive">
                    <table class="glass-table" id="enquiriesTable">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Subject</th>
                                <th>Message</th>
                                <th>Date</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($enquiries)): ?>
                                <tr><td colspan="7" style="text-align:center; color:var(--text-muted); padding:2rem;">No enquiries found.</td></tr>
                            <?php else: ?>
                                <?php foreach ($enquiries as $e): ?>
                                    <tr>
                                        <td><strong>#<?= $e['enquiry_id'] ?></strong></td>
                                        <td><?= htmlspecialchars($e['name']) ?></td>
                                        <td><a href="mailto:<?= htmlspecialchars($e['email']) ?>"><?= htmlspecialchars($e['email']) ?></a></td>
                                        <td><?= htmlspecialchars($e['subject'] ?: 'No Subject') ?></td>
                                        <td style="max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="<?= htmlspecialchars($e['message']) ?>">
                                            <span class="text-muted"><?= htmlspecialchars($e['message']) ?></span>
                                        </td>
                                        <td class="text-muted"><?= date('M d, Y', strtotime($e['created_at'])) ?></td>
                                        <td>
                                            <form method="POST" onsubmit="return confirm('Delete this enquiry?');" style="display:inline;">
                                                <input type="hidden" name="enquiry_id" value="<?= $e['enquiry_id'] ?>">
                                                <button type="submit" name="delete_enquiry" class="btn-danger"><i class="fa-solid fa-trash"></i> Delete</button>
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
        var search = document.getElementById('enquirySearchInput');
        var table = document.getElementById('enquiriesTable');
        if (!search || !table) return;
        search.addEventListener('input', function () {
            var q = search.value.trim().toLowerCase();
            table.querySelectorAll('tbody tr').forEach(function (row) {
                row.style.display = row.textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none';
            });
        });
    })();
</script>
</body>
</html>