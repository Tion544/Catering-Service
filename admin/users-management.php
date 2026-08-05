<?php
// admin/users-management.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

// Add Staff User
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_user'])) {
    $username = sanitize_input($_POST['username']);
    $email    = sanitize_input($_POST['email']);
    $password = $_POST['password'];
    $role     = sanitize_input($_POST['role']);

    if (!empty($username) && !empty($email) && !empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password, role) VALUES (:u, :e, :p, :r)");
            $stmt->execute(['u' => $username, 'e' => $email, 'p' => $hashed, 'r' => $role]);
            set_flash_message('success', "User '$username' created successfully!");
        } catch (PDOException $e) {
            set_flash_message('danger', "Failed to create user: Username/Email may already exist.");
        }
    }
    header("Location: users-management.php");
    exit();
}

try {
    $stmt = $pdo->query("SELECT user_id, username, email, role, created_at FROM users ORDER BY user_id ASC");
    $users = $stmt->fetchAll();
} catch (PDOException $e) {
    $users = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users Management - Adehye Admin</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="dashboard-wrapper">
    <aside class="sidebar" id="adminPageSidebar">
        <div style="display:flex; align-items:center; gap:0.65rem; margin-bottom:0.5rem;">
            <img src="../assets/images/logo.png" alt="Adehye Catering Logo" style="height:38px;">
            <h2 style="margin:0;">Adehye Admin</h2>
        </div>
        <p>Role: <?= htmlspecialchars(ucwords(str_replace('_', ' ', $_SESSION['user_role']))) ?></p>
        <hr style="border-color: rgba(255,255,255,0.2); margin: 1rem 0;">
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a></li>
            <li><a href="menu-management.php"><i class="fa-solid fa-utensils"></i> Menu Items</a></li>
            <li><a href="orders-management.php"><i class="fa-solid fa-receipt"></i> Food Orders</a></li>
            <li><a href="bookings-management.php"><i class="fa-solid fa-calendar-check"></i> Catering Bookings</a></li>
            <li><a href="enquiries-management.php"><i class="fa-solid fa-envelope"></i> Enquiries</a></li>
            <li><a href="users-management.php" class="active"><i class="fa-solid fa-users"></i> Staff Users</a></li>
            <li><a href="../index.php" target="_blank"><i class="fa-solid fa-globe"></i> View Website</a></li>
            <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a></li>
        </ul>
    </aside>

    <main class="dashboard-content">
        <button type="button" class="admin-page-toggle" id="adminPageToggle" aria-label="Toggle menu"><i class="fa-solid fa-bars"></i></button>
        <?php display_flash_message(); ?>
        <h2>Staff & User Accounts</h2>
        <br>

        <!-- Create User Form -->
        <div class="glass-card" style="margin-bottom: 2rem;">
            <h3>Create Staff User</h3>
            <form method="POST" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:1rem; margin-top:1rem;">
                <div>
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required placeholder="staff1">
                </div>
                <div>
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required placeholder="staff@adehye.com">
                </div>
                <div>
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="******">
                </div>
                <div>
                    <label>Role</label>
                    <select name="role" class="form-control">
                        <option value="staff">Staff</option>
                        <option value="catering_manager">Catering Manager</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                <div style="grid-column: 1 / -1;">
                    <button type="submit" name="add_user" class="btn-primary">Create User</button>
                </div>
            </form>
        </div>

        <!-- Users Table -->
        <div class="glass-card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:1rem; margin-bottom:0.5rem;">
                <h3 style="margin:0;">Registered Users</h3>
                <div style="position:relative; min-width:220px;">
                    <i class="fa-solid fa-magnifying-glass" style="position:absolute; left:0.9rem; top:50%; transform:translateY(-50%); color:var(--text-muted, #8a765a); font-size:0.85rem;"></i>
                    <input type="text" id="userSearchInput" class="form-control" placeholder="Search users..." style="padding-left:2.2rem;">
                </div>
            </div>
            <div class="table-responsive">
                <table class="glass-table" id="usersTable">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Created Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u): ?>
                            <tr>
                                <td>#<?= $u['user_id'] ?></td>
                                <td><?= htmlspecialchars($u['username']) ?></td>
                                <td><?= htmlspecialchars($u['email']) ?></td>
                                <td><span class="badge badge-completed"><?= htmlspecialchars($u['role']) ?></span></td>
                                <td><?= date('M d, Y', strtotime($u['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script src="../assets/js/main.js"></script>
<script src="../assets/js/admin.js"></script>
<script>
    (function () {
        var search = document.getElementById('userSearchInput');
        var table = document.getElementById('usersTable');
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