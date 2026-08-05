<?php
// track-order.php
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/includes/functions.php';

$search_term = trim($_GET['search'] ?? '');
$order_found = null;
$booking_found = null;

// Handle Customer Tapping "I Have Received My Order"
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['mark_received'])) {
    $confirm_order_id = (int)$_POST['order_id'];
    
    // Update order status to completed and log receipt time
    $stmt = $pdo->prepare("
        UPDATE orders 
        SET status = 'completed', updated_at = NOW() 
        WHERE order_id = :id AND status IN ('confirmed', 'out_for_delivery')
    ");
    $stmt->execute(['id' => $confirm_order_id]);

    set_flash_message('success', "Thank you! You have confirmed receipt of Order #$confirm_order_id.");
    header("Location: track-order.php?search=" . urlencode($search_term));
    exit();
}

// Handle Order Cancellation by Customer
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_order'])) {
    $cancel_id = (int)$_POST['order_id'];
    $stmt = $pdo->prepare("UPDATE orders SET status = 'cancelled' WHERE order_id = :id AND status = 'pending'");
    $stmt->execute(['id' => $cancel_id]);

    set_flash_message('success', "Order #$cancel_id has been cancelled.");
    header("Location: track-order.php?search=" . urlencode($search_term));
    exit();
}

// Handle Order Edit by Customer (only while still pending)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_order'])) {
    $edit_id      = (int)$_POST['order_id'];
    $new_phone    = sanitize_input($_POST['customer_phone'] ?? '');
    $new_address  = sanitize_input($_POST['delivery_address'] ?? '');
    $new_qty      = max(1, (int)($_POST['quantity'] ?? 1));

    // Only allow edits while the order is still pending
    $check = $pdo->prepare("SELECT order_id FROM orders WHERE order_id = :id AND status = 'pending'");
    $check->execute(['id' => $edit_id]);

    if ($check->fetch()) {
        try {
            $pdo->beginTransaction();

            $pdo->prepare("UPDATE orders SET customer_phone = :phone, delivery_address = :addr, updated_at = NOW() WHERE order_id = :id")
                ->execute(['phone' => $new_phone, 'addr' => $new_address, 'id' => $edit_id]);

            // Recalculate total based on the (single) order item's unit price
            $itemStmt = $pdo->prepare("SELECT order_item_id, price FROM order_items WHERE order_id = :id LIMIT 1");
            $itemStmt->execute(['id' => $edit_id]);
            $orderItem = $itemStmt->fetch();

            if ($orderItem) {
                $pdo->prepare("UPDATE order_items SET quantity = :qty WHERE order_item_id = :oiid")
                    ->execute(['qty' => $new_qty, 'oiid' => $orderItem['order_item_id']]);

                $new_total = $orderItem['price'] * $new_qty;
                $pdo->prepare("UPDATE orders SET total_amount = :total WHERE order_id = :id")
                    ->execute(['total' => $new_total, 'id' => $edit_id]);
            }

            $pdo->commit();
            set_flash_message('success', "Order #$edit_id has been updated.");
        } catch (PDOException $e) {
            $pdo->rollBack();
            set_flash_message('danger', 'Could not update order: ' . $e->getMessage());
        }
    } else {
        set_flash_message('danger', 'That order can no longer be edited.');
    }

    header("Location: track-order.php?search=" . urlencode($search_term));
    exit();
}

// Search DB for Order or Booking
if (!empty($search_term)) {
    $stmt1 = $pdo->prepare("SELECT * FROM orders WHERE order_id = :s1 OR customer_phone = :s2 ORDER BY created_at DESC LIMIT 1");
    $stmt1->execute(['s1' => $search_term, 's2' => $search_term]);
    $order_found = $stmt1->fetch();

    $stmt2 = $pdo->prepare("SELECT * FROM catering_bookings WHERE booking_id = :s1 OR phone = :s2 ORDER BY created_at DESC LIMIT 1");
    $stmt2->execute(['s1' => $search_term, 's2' => $search_term]);
    $booking_found = $stmt2->fetch();
}

// Fetch current quantity for the found order's item (used to pre-fill the Edit Order form)
$order_item_qty = 1;
if ($order_found) {
    $qStmt = $pdo->prepare("SELECT quantity FROM order_items WHERE order_id = :id LIMIT 1");
    $qStmt->execute(['id' => $order_found['order_id']]);
    $qRow = $qStmt->fetch();
    if ($qRow) { $order_item_qty = (int)$qRow['quantity']; }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Track Order Progress - Adehye Catering</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .progress-stepper {
            display: flex;
            justify-content: space-between;
            margin: 2rem 0;
            position: relative;
        }
        .progress-stepper::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 4px;
            background: #e0e0e0;
            z-index: 1;
            transform: translateY(-50%);
        }
        .step {
            position: relative;
            z-index: 2;
            background: #fff;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            border: 2px solid #ccc;
            font-size: 0.85rem;
            font-weight: 600;
            color: #666;
        }
        .step.active {
            border-color: #800020;
            background: #800020;
            color: #fff;
        }
        .btn-received {
            background-color: #2e7d32;
            color: white;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
            margin-top: 1rem;
            font-size: 1rem;
        }
        .btn-received:hover { background-color: #1b5e20; }
    </style>
</head>
<body>

<?php include __DIR__ . '/includes/header.php'; ?>

<div class="container" style="padding: 3rem 1rem; max-width: 750px; margin: 0 auto;">
    <h2><i class="fa-solid fa-route"></i> Live Order Tracking</h2>
    <p>Enter your <strong>Order ID</strong> or <strong>Phone Number</strong> below:</p>

    <form method="GET" action="track-order.php" style="display: flex; gap: 0.5rem; margin-top: 1rem;">
        <input type="text" name="search" class="form-control" value="<?= htmlspecialchars($search_term) ?>" placeholder="e.g. 101 or 0240000000" required>
        <button type="submit" class="btn-primary"><i class="fa-solid fa-magnifying-glass"></i> Track</button>
    </form>

    <?php display_flash_message(); ?>

    <?php if (!empty($search_term)): ?>
        <hr style="margin: 2rem 0; opacity: 0.3;">

        <!-- FOOD ORDER RESULT -->
        <?php if ($order_found): ?>
            <?php 
                $st = strtolower($order_found['status']); 
            ?>
            <div class="glass-card" style="padding: 1.5rem; border-radius: 16px; background: rgba(255,255,255,0.7);">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <h3>Order #<?= $order_found['order_id'] ?></h3>
                    <span class="badge" style="background:#800020; color:#fff; padding:0.4rem 0.8rem; border-radius:12px;">
                        <?= strtoupper($st) ?>
                    </span>
                </div>

                <p style="margin-top:0.5rem;"><strong>Customer Name:</strong> <?= htmlspecialchars($order_found['customer_name']) ?></p>
                <p><strong>Total Amount:</strong> <?= format_currency($order_found['total_amount']) ?></p>

                <!-- Visual Progress Bar -->
                <div class="progress-stepper">
                    <div class="step <?= in_array($st, ['pending', 'confirmed', 'out_for_delivery', 'completed']) ? 'active' : '' ?>">1. Pending</div>
                    <div class="step <?= in_array($st, ['confirmed', 'out_for_delivery', 'completed']) ? 'active' : '' ?>">2. Preparing</div>
                    <div class="step <?= in_array($st, ['out_for_delivery', 'completed']) ? 'active' : '' ?>">3. Out for Delivery</div>
                    <div class="step <?= $st === 'completed' ? 'active' : '' ?>">4. Completed</div>
                </div>

                <!-- Customer Action: Tap Received -->
                <?php if (in_array($st, ['confirmed', 'out_for_delivery'])): ?>
                    <form method="POST" onsubmit="return confirm('Confirm that you have received your food package?');">
                        <input type="hidden" name="order_id" value="<?= $order_found['order_id'] ?>">
                        <button type="submit" name="mark_received" class="btn-received">
                            <i class="fa-solid fa-circle-check"></i> I Have Received My Order
                        </button>
                    </form>
                <?php endif; ?>

                <!-- Customer Actions: Edit / Cancel Pending Order -->
                <?php if ($st === 'pending'): ?>
                    <div style="display:flex; gap:0.75rem; flex-wrap:wrap; margin-top:1rem;">
                        <button type="button" class="btn-primary" style="background:#2c5aa0;" onclick="document.getElementById('editOrderForm').style.display='block'; this.style.display='none';">
                            <i class="fa-solid fa-pen"></i> Edit Order
                        </button>
                        <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                            <input type="hidden" name="order_id" value="<?= $order_found['order_id'] ?>">
                            <button type="submit" name="cancel_order" class="btn-primary" style="background:#c62828;">Cancel Order</button>
                        </form>
                    </div>

                    <form method="POST" id="editOrderForm" style="display:none; margin-top:1rem; padding:1.25rem; border-radius:12px; background:rgba(255,255,255,0.6); border:1px solid var(--glass-border);">
                        <input type="hidden" name="order_id" value="<?= $order_found['order_id'] ?>">
                        <div class="form-group">
                            <label>Phone Number</label>
                            <input type="text" name="customer_phone" class="form-control" value="<?= htmlspecialchars($order_found['customer_phone']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Delivery Address</label>
                            <input type="text" name="delivery_address" class="form-control" value="<?= htmlspecialchars($order_found['delivery_address']) ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Quantity</label>
                            <input type="number" name="quantity" min="1" class="form-control" value="<?= (int)$order_item_qty ?>" required>
                        </div>
                        <button type="submit" name="edit_order" class="btn-primary">Save Changes</button>
                    </form>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- CATERING BOOKING RESULT -->
        <?php if ($booking_found): ?>
            <div class="glass-card" style="padding: 1.5rem; border-radius: 16px; margin-top: 1.5rem; background: rgba(255,255,255,0.7);">
                <h3>Catering Event Booking #<?= $booking_found['booking_id'] ?></h3>
                <p><strong>Event:</strong> <?= htmlspecialchars($booking_found['event_type']) ?></p>
                <p><strong>Event Date:</strong> <?= date('M d, Y', strtotime($booking_found['event_date'])) ?></p>
                <p><strong>Status:</strong> 
                    <span class="badge" style="background:#2e7d32; color:#fff; padding:0.3rem 0.8rem; border-radius:12px;">
                        <?= strtoupper($booking_found['status']) ?>
                    </span>
                </p>
            </div>
        <?php endif; ?>

        <?php if (!$order_found && !$booking_found): ?>
            <p style="color: red; margin-top: 1.5rem;">No active order or booking found for "<?= htmlspecialchars($search_term) ?>".</p>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>

</body>
</html>