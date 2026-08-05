<?php
// actions/process_booking.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customer_name    = sanitize_input($_POST['customer_name'] ?? '');
    $email            = sanitize_input($_POST['email'] ?? '');
    $phone            = sanitize_input($_POST['phone'] ?? '');
    $event_type       = sanitize_input($_POST['event_type'] ?? '');
    $event_date       = sanitize_input($_POST['event_date'] ?? '');
    $guests_count     = (int)($_POST['guests_count'] ?? 0);
    $special_requests = sanitize_input($_POST['special_requests'] ?? '');

    if (empty($customer_name) || empty($email) || empty($phone) || empty($event_type) || empty($event_date) || $guests_count <= 0) {
        set_flash_message('danger', 'Please fill in all required event booking details.');
        header("Location: ../book-catering.php");
        exit();
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO catering_bookings (customer_name, email, phone, event_type, event_date, guests_count, special_requests) VALUES (:name, :email, :phone, :type, :date, :guests, :notes)");
        $stmt->execute([
            'name'   => $customer_name,
            'email'  => $email,
            'phone'  => $phone,
            'type'   => $event_type,
            'date'   => $event_date,
            'guests' => $guests_count,
            'notes'  => $special_requests
        ]);

        $booking_id = $pdo->lastInsertId();

        set_flash_message('success', 'Your catering booking request has been submitted successfully!');
        header("Location: ../booking-success.php?booking_id=" . $booking_id);
        exit();

    } catch (PDOException $e) {
        set_flash_message('danger', 'Failed to submit booking: ' . $e->getMessage());
        header("Location: ../book-catering.php");
        exit();
    }
} else {
    header("Location: ../book-catering.php");
    exit();
}