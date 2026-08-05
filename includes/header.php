<?php
// includes/header.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/functions.php';

$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adehye Catering Services</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png">
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- FontAwesome icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

<!-- <div class="video-bg-wrapper" aria-hidden="true">
    <video class="video-bg" autoplay muted loop playsinline>
        <source src="assets/images/8964522-hd_1920_1080_25fps.mp4" type="video/mp4">
    </video>
    <div class="video-bg-overlay"></div>
</div> -->

<header class="glass-nav">
    <a href="index.php" class="nav-logo">
        <img src="assets/images/logo.png" alt="Adehye Catering Logo">
        <span class="nav-site-name">Adehye Catering Services</span>
    </a>
    <button class="nav-toggle" id="navToggleBtn" aria-label="Toggle navigation menu">
        <i class="fa-solid fa-bars"></i>
    </button>
    <nav>
        <ul class="nav-links" id="navLinks">
            <li><a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Home</a></li>
            <li><a href="menu.php" class="<?= $current_page == 'menu.php' ? 'active' : '' ?>">Menu</a></li>
            <li><a href="book-catering.php" class="<?= $current_page == 'book-catering.php' ? 'active' : '' ?>">Book Catering</a></li>
            <li><a href="order-food.php" class="<?= $current_page == 'order-food.php' ? 'active' : '' ?>">Order Food</a></li>
            <li><a href="about.php" class="<?= $current_page == 'about.php' ? 'active' : '' ?>">About Us</a></li>
            <li><a href="gallery.php" class="<?= $current_page == 'gallery.php' ? 'active' : '' ?>">Gallery</a></li>
            <li><a href="contact.php" class="<?= $current_page == 'contact.php' ? 'active' : '' ?>">Contact</a></li>
            <li><a href="track-order.php" class="<?= $current_page == 'track-order.php' ? 'active' : '' ?>"><i class="fa-solid fa-truck-fast"></i> Track Order</a></li>
            <li><a href="admin/index.php" class="btn-primary">Admin Portal</a></li>
        </ul>
    </nav>
</header>

<?php display_flash_message(); ?>