<?php
// booking-success.php
require_once __DIR__ . '/includes/header.php';

$booking_id = isset($_GET['booking_id']) ? (int)$_GET['booking_id'] : 0;
?>

<div class="auth-wrapper">
    <div class="glass-card text-center" style="max-width: 500px; padding: 3rem;">
        <i class="fa-solid fa-calendar-check" style="font-size: 4rem; color: #2e7d32; margin-bottom: 1rem;"></i>
        <h2 style="color: var(--primary-burgundy); margin-bottom: 0.5rem;">Booking Received!</h2>
        <p style="margin-bottom: 1.5rem;">Your booking request reference is <strong>#<?= $booking_id ?></strong>. Our catering manager will contact you shortly to confirm the event details.</p>
        
        <a href="index.php" class="btn-primary">Return Home</a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>