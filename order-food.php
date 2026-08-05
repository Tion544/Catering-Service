<?php
// order-food.php
require_once __DIR__ . '/includes/header.php';

$selected_item_id = isset($_GET['item_id']) ? (int)$_GET['item_id'] : 0;

// Fetch menu items for dropdown selection
try {
    $stmt = $pdo->query("SELECT * FROM menu_items WHERE is_available = 1");
    $menu_items = $stmt->fetchAll();
} catch (PDOException $e) {
    $menu_items = [];
}
?>

<div class="auth-wrapper">
    <div class="glass-card" style="width: 100%; max-width: 600px;">
        <h2 class="section-title">Place Your Order</h2>

        <form action="actions/process_order.php" method="POST">
            <div class="form-group">
                <label for="item_id">Select Dish</label>
                <select name="item_id" id="item_id" class="form-control" required>
                    <option value="">-- Choose a Meal --</option>
                    <?php foreach ($menu_items as $meal): ?>
                        <option value="<?= $meal['item_id'] ?>" <?= $selected_item_id == $meal['item_id'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($meal['name']) ?> - <?= format_currency($meal['price']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" class="form-control" value="1" min="1" max="50" required>
            </div>

            <div class="form-group">
                <label for="customer_name">Full Name</label>
                <input type="text" id="customer_name" name="customer_name" class="form-control" required placeholder="John Doe">
            </div>

            <div class="form-group">
                <label for="customer_email">Email Address</label>
                <input type="email" id="customer_email" name="customer_email" class="form-control" required placeholder="john@example.com">
            </div>

            <div class="form-group">
                <label for="customer_phone">Phone Number</label>
                <input type="tel" id="customer_phone" name="customer_phone" class="form-control" required placeholder="024XXXXXXX">
            </div>

            <div class="form-group">
                <label for="delivery_address">Delivery Address</label>
                <textarea id="delivery_address" name="delivery_address" class="form-control" rows="3" required placeholder="Enter delivery location"></textarea>
                <button type="button" id="useLocationBtn" class="btn-primary btn-secondary btn-sm" style="margin-top:0.5rem;">
                    <i class="fa-solid fa-location-crosshairs"></i> Use My Current Location
                </button>
                <span id="locationStatus" style="display:block; margin-top:0.4rem; font-size:0.82rem; color:var(--text-body);"></span>
            </div>

            <div class="form-group">
                <label for="payment_method">Payment Method</label>
                <select name="payment_method" id="payment_method" class="form-control">
                    <option value="MTN MoMo">MTN Mobile Money (MoMo)</option>
                    <option value="Telecel Cash">Telecel Cash</option>
                    <option value="Card">Credit/Debit Card</option>
                    <option value="Cash on Delivery">Cash on Delivery</option>
                </select>
            </div>

            <!-- Mobile Money fields -->
            <div class="form-group payment-fields" id="momoFields" style="display:none;">
                <label for="momo_number">Mobile Money Number</label>
                <input type="tel" id="momo_number" name="momo_number" class="form-control" placeholder="024XXXXXXX">
            </div>

            <!-- Card fields -->
            <div class="payment-fields" id="cardFields" style="display:none;">
                <div class="form-group">
                    <label for="card_number">Card Number</label>
                    <input type="text" id="card_number" name="card_number" class="form-control" placeholder="1234 5678 9012 3456" maxlength="19" autocomplete="cc-number">
                </div>
                <div style="display:flex; gap:1rem;">
                    <div class="form-group" style="flex:1;">
                        <label for="card_expiry">Expiry (MM/YY)</label>
                        <input type="text" id="card_expiry" name="card_expiry" class="form-control" placeholder="MM/YY" maxlength="5" autocomplete="cc-exp">
                    </div>
                    <div class="form-group" style="flex:1;">
                        <label for="card_cvv">CVV</label>
                        <input type="password" id="card_cvv" name="card_cvv" class="form-control" placeholder="123" maxlength="4" autocomplete="cc-csc">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-primary btn-block">Confirm & Place Order</button>
        </form>
    </div>
</div>

<script>
(function () {
    var paymentSelect = document.getElementById('payment_method');
    var momoFields = document.getElementById('momoFields');
    var cardFields = document.getElementById('cardFields');

    function updatePaymentFields() {
        var val = paymentSelect.value;
        var isMomo = (val === 'MTN MoMo' || val === 'Telecel Cash');
        var isCard = (val === 'Card');
        momoFields.style.display = isMomo ? 'block' : 'none';
        cardFields.style.display = isCard ? 'block' : 'none';
        document.getElementById('momo_number').required = isMomo;
        document.getElementById('card_number').required = isCard;
        document.getElementById('card_expiry').required = isCard;
        document.getElementById('card_cvv').required = isCard;
    }
    paymentSelect.addEventListener('change', updatePaymentFields);
    updatePaymentFields();

    // Auto-detect delivery location (like Bolt/delivery apps)
    var locBtn = document.getElementById('useLocationBtn');
    var status = document.getElementById('locationStatus');
    var addressField = document.getElementById('delivery_address');

    locBtn.addEventListener('click', function () {
        if (!navigator.geolocation) {
            status.textContent = 'Location services are not supported by your browser.';
            return;
        }
        status.textContent = 'Detecting your location...';
        navigator.geolocation.getCurrentPosition(function (pos) {
            var lat = pos.coords.latitude;
            var lon = pos.coords.longitude;
            fetch('https://nominatim.openstreetmap.org/reverse?format=json&lat=' + lat + '&lon=' + lon)
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data && data.display_name) {
                        addressField.value = data.display_name;
                        status.textContent = 'Location detected and filled in below.';
                    } else {
                        status.textContent = 'Could not determine your address. Please type it manually.';
                    }
                })
                .catch(function () {
                    status.textContent = 'Could not reach the location service. Please type your address manually.';
                });
        }, function () {
            status.textContent = 'Location permission denied. Please type your address manually.';
        });
    });
})();
</script>

<?php require_once __DIR__ . '/includes/footer.php'; ?>