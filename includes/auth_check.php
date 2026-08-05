<?php
// includes/auth_check.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../admin/index.php?error=unauthorized");
    exit();
}

/**
 * Check if the logged-in user has specific role permissions
 */
function check_role($allowed_roles = []) {
    if (!isset($_SESSION['user_role']) || !in_array($_SESSION['user_role'], $allowed_roles)) {
        header("Location: ../admin/dashboard.php?error=forbidden");
        exit();
    }
}
?>