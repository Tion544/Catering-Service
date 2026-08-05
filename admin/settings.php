<?php
// admin/settings.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_check.php';

ensure_profile_image_column($pdo);

$user_id = (int)$_SESSION['user_id'];

// ---------- Handle profile update (name, email, profile picture) ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $username = sanitize_input($_POST['username'] ?? '');
    $email    = sanitize_input($_POST['email'] ?? '');

    $image_sql = '';
    $params = ['username' => $username, 'email' => $email, 'id' => $user_id];

    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $file_ext = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
        $allowed_exts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (in_array($file_ext, $allowed_exts)) {
            $new_filename = 'avatar_' . $user_id . '_' . time() . '.' . $file_ext;
            $upload_path = __DIR__ . '/../assets/images/' . $new_filename;
            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $upload_path)) {
                $image_sql = ', profile_image = :img';
                $params['img'] = $new_filename;
            } else {
                set_flash_message('danger', 'Failed to upload profile picture.');
            }
        } else {
            set_flash_message('danger', 'Invalid image type. Only JPG, PNG, WEBP, and GIF allowed.');
        }
    }

    if (!empty($username) && !empty($email)) {
        try {
            $stmt = $pdo->prepare("UPDATE users SET username = :username, email = :email $image_sql WHERE user_id = :id");
            $stmt->execute($params);
            $_SESSION['username'] = $username;
            set_flash_message('success', 'Profile updated successfully.');
        } catch (PDOException $e) {
            set_flash_message('danger', 'Failed to update profile: username or email may already be taken.');
        }
    } else {
        set_flash_message('danger', 'Username and email are required.');
    }
    header("Location: settings.php");
    exit();
}

// ---------- Handle password change ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['change_password'])) {
    $current  = $_POST['current_password'] ?? '';
    $new      = $_POST['new_password'] ?? '';
    $confirm  = $_POST['confirm_password'] ?? '';

    try {
        $stmt = $pdo->prepare("SELECT password FROM users WHERE user_id = :id");
        $stmt->execute(['id' => $user_id]);
        $row = $stmt->fetch();

        if (!$row || !password_verify($current, $row['password'])) {
            set_flash_message('danger', 'Current password is incorrect.');
        } elseif (strlen($new) < 6) {
            set_flash_message('danger', 'New password must be at least 6 characters.');
        } elseif ($new !== $confirm) {
            set_flash_message('danger', 'New password and confirmation do not match.');
        } else {
            $hashed = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE users SET password = :p WHERE user_id = :id");
            $stmt->execute(['p' => $hashed, 'id' => $user_id]);
            set_flash_message('success', 'Password changed successfully.');
        }
    } catch (PDOException $e) {
        set_flash_message('danger', 'Failed to change password.');
    }
    header("Location: settings.php");
    exit();
}

// ---------- Fetch current user ----------
try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = :id");
    $stmt->execute(['id' => $user_id]);
    $current_user = $stmt->fetch();
} catch (PDOException $e) {
    $current_user = ['username' => $_SESSION['username'] ?? 'Admin', 'email' => ''];
}

$pending_orders = 0;
$pending_bookings = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings – Adehye Admin</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
<div class="admin-layout">
    <?php require __DIR__ . '/includes/sidebar.php'; ?>

    <div class="admin-main">
        <header class="admin-topbar">
            <div class="topbar-left">
                <h1>Account Settings</h1>
                <p>Update your profile details and password.</p>
            </div>
            <div class="topbar-right">
                <a href="dashboard.php" class="topbar-icon-btn" title="Dashboard"><i class="fa-solid fa-chart-pie"></i></a>
                <?php require __DIR__ . '/includes/topbar-right.php'; ?>
            </div>
        </header>

        <main class="admin-content">
            <?php display_flash_message(); ?>

            <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap:1.5rem;">

                <!-- Profile Details -->
                <div class="glass-card">
                    <div class="panel-header">
                        <span class="panel-title"><i class="fa-solid fa-id-card"></i> Profile Details</span>
                    </div>
                    <form method="POST" enctype="multipart/form-data">
                        <div style="display:flex; align-items:center; gap:1rem; margin-bottom:1.25rem;">
                            <div style="width:64px; height:64px; border-radius:50%; overflow:hidden; background:var(--gold-dim); display:flex; align-items:center; justify-content:center; border:1px solid var(--gold-border);">
                                <?php if (!empty($current_user['profile_image'])): ?>
                                    <img src="../assets/images/<?= htmlspecialchars($current_user['profile_image']) ?>" alt="Profile" style="width:100%; height:100%; object-fit:cover;">
                                <?php else: ?>
                                    <i class="fa-solid fa-user" style="font-size:1.5rem; color:var(--gold);"></i>
                                <?php endif; ?>
                            </div>
                            <div>
                                <label style="margin-bottom:0.35rem;">Profile Picture</label>
                                <input type="file" name="profile_image" class="form-control" accept="image/*">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required value="<?= htmlspecialchars($current_user['username'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($current_user['email'] ?? '') ?>">
                        </div>

                        <button type="submit" name="update_profile" class="btn-primary">Save Profile</button>
                    </form>
                </div>

                <!-- Change Password -->
                <div class="glass-card">
                    <div class="panel-header">
                        <span class="panel-title"><i class="fa-solid fa-lock"></i> Change Password</span>
                    </div>
                    <form method="POST">
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" name="current_password" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" name="new_password" class="form-control" required minlength="6">
                        </div>
                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <input type="password" name="confirm_password" class="form-control" required minlength="6">
                        </div>
                        <button type="submit" name="change_password" class="btn-primary">Update Password</button>
                    </form>
                </div>

            </div>
        </main>
    </div>
</div>
<script src="../assets/js/admin.js"></script>
</body>
</html>
