<?php
// actions/process_enquiry.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = sanitize_input($_POST['name'] ?? '');
    $email   = sanitize_input($_POST['email'] ?? '');
    $subject = sanitize_input($_POST['subject'] ?? '');
    $message = sanitize_input($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        set_flash_message('danger', 'Please fill in all required fields.');
        header("Location: ../contact.php");
        exit();
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO enquiries (name, email, subject, message) VALUES (:name, :email, :subject, :message)");
        $stmt->execute([
            'name'    => $name,
            'email'   => $email,
            'subject' => $subject,
            'message' => $message
        ]);

        set_flash_message('success', 'Thank you! Your message has been sent successfully.');
        header("Location: ../contact.php");
        exit();

    } catch (PDOException $e) {
        set_flash_message('danger', 'Failed to send enquiry: ' . $e->getMessage());
        header("Location: ../contact.php");
        exit();
    }
} else {
    header("Location: ../contact.php");
    exit();
}