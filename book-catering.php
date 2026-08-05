<?php
// book-catering.php
require_once __DIR__ . '/includes/header.php';
?>

<div class="auth-wrapper">
    <div class="glass-card" style="width: 100%; max-width: 650px;">
        <h2 class="section-title">Book Catering for Your Event</h2>

        <form action="actions/process_booking.php" method="POST">
            <div class="form-group">
                <label for="customer_name">Full Name</label>
                <input type="text" id="customer_name" name="customer_name" class="form-control" required placeholder="John Doe">
            </div>

            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" required placeholder="john@example.com">
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="phone" class="form-control" required placeholder="024XXXXXXX">
            </div>

            <div class="form-group">
                <label for="event_type">Event Type</label>
                <select name="event_type" id="event_type" class="form-control" required>
                    <option value="">-- Select Event Type --</option>
                    <option value="Wedding">Wedding Ceremony</option>
                    <option value="Corporate">Corporate Gathering</option>
                    <option value="Birthday">Birthday Party</option>
                    <option value="Funeral">Funeral Reception</option>
                    <option value="Private Dinner">Private Dinner</option>
                    <option value="Other">Other Event</option>
                </select>
            </div>

            <div class="form-group">
                <label for="event_date">Event Date</label>
                <input type="date" id="event_date" name="event_date" class="form-control" required min="<?= date('Y-m-d') ?>">
            </div>

            <div class="form-group">
                <label for="guests_count">Estimated Number of Guests</label>
                <input type="number" id="guests_count" name="guests_count" class="form-control" min="10" placeholder="e.g., 150" required>
            </div>

            <div class="form-group">
                <label for="special_requests">Special Requests / Menu Preferences</label>
                <textarea id="special_requests" name="special_requests" class="form-control" rows="3" placeholder="Tell us about special dietary needs or specific dishes..."></textarea>
            </div>

            <button type="submit" class="btn-primary btn-block">Submit Catering Request</button>
        </form>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>