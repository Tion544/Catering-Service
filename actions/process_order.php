<?php
// actions/process_order.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

ensure_payment_detail_column($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name  = sanitize_input($_POST['customer_name'] ?? '');
    $customer_email = sanitize_input($_POST['customer_email'] ?? '');
    $customer_phone = sanitize_input($_POST['customer_phone'] ?? '');
    $delivery_addr  = sanitize_input($_POST['delivery_address'] ?? '');
    $item_id        = (int)($_POST['item_id'] ?? 0);
    $quantity       = (int)($_POST['quantity'] ?? 1);
    $payment_method = sanitize_input($_POST['payment_method'] ?? 'MoMo');

    // Build a safe, non-sensitive payment detail summary.
    // NOTE: full card numbers / CVVs are intentionally never stored — only
    // a masked reference is kept, since this is not a PCI-compliant payment
    // processor. In production, card payments should go through a real
    // payment gateway (Paystack, Stripe, etc.) instead of raw form fields.
    $payment_detail = null;
    if ($payment_method === 'MTN MoMo' || $payment_method === 'Telecel Cash') {
        $momo = sanitize_input($_POST['momo_number'] ?? '');
        $payment_detail = $momo ? $momo : null;
    } elseif ($payment_method === 'Card') {
        $card_raw = preg_replace('/\D/', '', $_POST['card_number'] ?? '');
        if (strlen($card_raw) >= 4) {
            $payment_detail = 'Card ending in ' . substr($card_raw, -4);
        }
    }

    if (empty($customer_name) || empty($customer_email) || empty($customer_phone) || empty($delivery_addr) || $item_id <= 0) {
        set_flash_message('danger', 'Please fill in all required order details.');
        header("Location: ../order-food.php?item_id=" . $item_id);
        exit();
    }

    try {
        // Fetch item details to calculate total
        $stmt = $pdo->prepare("SELECT price FROM menu_items WHERE item_id = :id");
        $stmt->execute(['id' => $item_id]);
        $item = $stmt->fetch();

        if (!$item) {
            set_flash_message('danger', 'Selected food item not found.');
            header("Location: ../menu.php");
            exit();
        }

        $total_amount = $item['price'] * $quantity;

        // Start transaction
        $pdo->beginTransaction();

        // Insert Order
        $stmt_order = $pdo->prepare("INSERT INTO orders (customer_name, customer_email, customer_phone, delivery_address, total_amount, payment_method, payment_detail) VALUES (:name, :email, :phone, :addr, :total, :pay, :pay_detail)");
        $stmt_order->execute([
            'name'  => $customer_name,
            'email' => $customer_email,
            'phone' => $customer_phone,
            'addr'  => $delivery_addr,
            'total' => $total_amount,
            'pay'   => $payment_method,
            'pay_detail' => $payment_detail
        ]);

        $order_id = $pdo->lastInsertId();

        // Insert Order Item
        $stmt_item = $pdo->prepare("INSERT INTO order_items (order_id, item_id, quantity, price) VALUES (:order_id, :item_id, :qty, :price)");
        $stmt_item->execute([
            'order_id' => $order_id,
            'item_id'  => $item_id,
            'qty'      => $quantity,
            'price'    => $item['price']
        ]);

        $pdo->commit();

        set_flash_message('success', "Order #$order_id placed successfully!");
        header("Location: ../order-success.php?order_id=" . $order_id);
        exit();

    } catch (PDOException $e) {
        $pdo->rollBack();
        set_flash_message('danger', 'Failed to process order: ' . $e->getMessage());
        header("Location: ../order-food.php?item_id=" . $item_id);
        exit();
    }
} else {
    header("Location: ../menu.php");
    exit();
}