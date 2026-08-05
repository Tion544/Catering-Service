<?php
// includes/functions.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Sanitize user input to prevent XSS attacks
 */
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Format monetary values to Ghanaian Cedi (GHS)
 */
function format_currency($amount) {
    return 'GH₵ ' . number_format((float)$amount, 2, '.', ',');
}

/**
 * Flash notification message helper
 */
/**
 * Get pending order/booking counts for the admin notification bell.
 * Fails safe (returns zeros) if tables/columns are missing.
 */
/**
 * Make sure the users table has a profile_image column (self-heals on
 * older databases exported before this feature existed).
 */
/**
 * Make sure the orders table has a payment_detail column (self-heals on
 * older databases exported before this feature existed).
 */
function ensure_payment_detail_column($pdo) {
    static $checked = false;
    if ($checked) return;
    $checked = true;
    try {
        $col = $pdo->query("SHOW COLUMNS FROM orders LIKE 'payment_detail'")->fetch();
        if (!$col) {
            $pdo->exec("ALTER TABLE orders ADD COLUMN payment_detail VARCHAR(60) NULL DEFAULT NULL");
        }
    } catch (PDOException $e) {
        // Ignore — order will still save, just without a payment detail summary.
    }
}

function ensure_profile_image_column($pdo) {
    static $checked = false;
    if ($checked) return;
    $checked = true;
    try {
        $col = $pdo->query("SHOW COLUMNS FROM users LIKE 'profile_image'")->fetch();
        if (!$col) {
            $pdo->exec("ALTER TABLE users ADD COLUMN profile_image VARCHAR(255) NULL DEFAULT NULL");
        }
    } catch (PDOException $e) {
        // Ignore — page will just fall back to the default avatar icon.
    }
}

function get_admin_notifications($pdo) {
    $pending_orders = 0;
    $pending_bookings = 0;
    try {
        $pending_orders = (int)$pdo->query("SELECT COUNT(*) FROM orders WHERE status = 'pending'")->fetchColumn();
    } catch (PDOException $e) { $pending_orders = 0; }
    try {
        $pending_bookings = (int)$pdo->query("SELECT COUNT(*) FROM catering_bookings WHERE status = 'pending'")->fetchColumn();
    } catch (PDOException $e) { $pending_bookings = 0; }
    return [
        'pending_orders'   => $pending_orders,
        'pending_bookings' => $pending_bookings,
        'total'            => $pending_orders + $pending_bookings,
    ];
}

/**
 * Get the logged-in admin's profile image filename, if the column/table supports it.
 * Returns null if unavailable so callers can fall back to a default icon.
 */
function get_admin_profile_image($pdo) {
    if (empty($_SESSION['user_id'])) return null;
    try {
        $stmt = $pdo->prepare("SELECT profile_image FROM users WHERE user_id = :id");
        $stmt->execute(['id' => $_SESSION['user_id']]);
        $row = $stmt->fetch();
        return $row && !empty($row['profile_image']) ? $row['profile_image'] : null;
    } catch (PDOException $e) {
        return null;
    }
}

function set_flash_message($type, $message) {
    $_SESSION['flash_message'] = [
        'type' => $type, // 'success', 'danger', 'info', 'warning'
        'message' => $message
    ];
}

function display_flash_message() {
    if (isset($_SESSION['flash_message'])) {
        $msg = $_SESSION['flash_message'];
        echo '<div class="glass-alert alert-' . htmlspecialchars($msg['type']) . '">' . htmlspecialchars($msg['message']) . '</div>';
        unset($_SESSION['flash_message']);
    }
}
?>