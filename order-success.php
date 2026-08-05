<?php
// order-success.php
require_once __DIR__ . '/includes/header.php';

$order_id = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

$order = null;
$items = [];
try {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE order_id = :id");
    $stmt->execute(['id' => $order_id]);
    $order = $stmt->fetch();

    if ($order) {
        $stmt2 = $pdo->prepare("SELECT oi.quantity, oi.price, mi.name, mi.image
                                 FROM order_items oi
                                 LEFT JOIN menu_items mi ON oi.item_id = mi.item_id
                                 WHERE oi.order_id = :id");
        $stmt2->execute(['id' => $order_id]);
        $items = $stmt2->fetchAll();
    }
} catch (PDOException $e) {
    $order = null;
}
?>

<div class="auth-wrapper">
    <div class="glass-card" style="max-width: 560px; width: 100%; padding: 2.5rem;">
        <div style="text-align:center; margin-bottom: 1.5rem;">
            <i class="fa-solid fa-circle-check" style="font-size: 3.5rem; color: #2e7d32; margin-bottom: 1rem;"></i>
            <h2 style="color: var(--primary-burgundy); margin-bottom: 0.25rem;">Order Confirmed!</h2>
            <?php if ($order): ?>
                <p style="margin-bottom: 0;">Thank you, <strong><?= htmlspecialchars($order['customer_name']) ?></strong>. Your order reference is <strong>#<?= $order['order_id'] ?></strong>.</p>
            <?php else: ?>
                <p>We couldn't find that order. If you just placed one, please check your email for confirmation.</p>
            <?php endif; ?>
        </div>

        <?php if ($order): ?>
            <div style="border-top: 1px solid var(--glass-border); padding-top: 1.25rem; margin-top: 1rem;">
                <h4 style="color: var(--primary-burgundy); margin-bottom: 0.75rem;">Order Summary</h4>
                <?php foreach ($items as $it): ?>
                    <div style="display:flex; justify-content:space-between; align-items:center; padding: 0.5rem 0; border-bottom: 1px solid rgba(0,0,0,0.06);">
                        <span><?= htmlspecialchars($it['name'] ?: 'Item') ?> <span style="color: var(--text-body);">x<?= (int)$it['quantity'] ?></span></span>
                        <strong><?= format_currency($it['price'] * $it['quantity']) ?></strong>
                    </div>
                <?php endforeach; ?>
                <div style="display:flex; justify-content:space-between; padding-top: 0.85rem; font-size: 1.1rem;">
                    <strong>Total</strong>
                    <strong style="color: var(--primary-burgundy);"><?= format_currency($order['total_amount']) ?></strong>
                </div>
            </div>

            <div style="border-top: 1px solid var(--glass-border); padding-top: 1.25rem; margin-top: 1.25rem; display:grid; gap:0.6rem;">
                <div><i class="fa-solid fa-location-dot" style="color: var(--accent-gold); width:18px;"></i> <?= htmlspecialchars($order['delivery_address']) ?></div>
                <div><i class="fa-solid fa-credit-card" style="color: var(--accent-gold); width:18px;"></i>
                    <?= htmlspecialchars($order['payment_method']) ?>
                    <?php if (!empty($order['payment_detail'])): ?>
                        &mdash; <?= htmlspecialchars($order['payment_detail']) ?>
                    <?php endif; ?>
                </div>
                <div><i class="fa-solid fa-phone" style="color: var(--accent-gold); width:18px;"></i> <?= htmlspecialchars($order['customer_phone']) ?></div>
            </div>
        <?php endif; ?>

        <div style="text-align:center; margin-top: 1.75rem;">
            <a href="menu.php" class="btn-primary">Back to Menu</a>
            <?php if ($order): ?>
                <a href="track-order.php?search=<?= $order['order_id'] ?>" class="btn-primary btn-secondary">Track This Order</a>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>