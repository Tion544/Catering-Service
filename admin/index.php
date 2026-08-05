<?php

// admin/index.php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

// Always show the login form here — even if an admin session is
// already active — so the public "Admin Portal" link always asks
// for credentials first. (Already-authenticated pages like
// dashboard.php still work fine via auth_check.php.)
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Adehye Catering</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="auth-wrapper">
    <div class="glass-card auth-card">
        <div style="text-align:center; margin-bottom:1.25rem;">
            <img src="../assets/images/logo.png" alt="Adehye Catering Logo" style="height:56px; margin:0 auto;">
        </div>
        <h2 style="text-align: center; color: var(--primary-burgundy); margin-bottom: 1.5rem;">Adehye Portal Login</h2>
        
        <?php display_flash_message(); ?>

        <form action="../actions/process_login.php" method="POST">
            <div class="form-group">
                <label for="username">Username or Email</label>
                <input type="text" id="username" name="username" class="form-control" required placeholder="Enter username">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" required placeholder="Enter password">
            </div>

            <button type="submit" class="btn-primary btn-block">Log In</button>
        </form>
    </div>
</div>

</body>
</html>