<?php
// actions/process_login.php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize_input($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        set_flash_message('danger', 'Please fill in all fields.');
        header("Location: ../admin/index.php");
        exit();
    }

    try {
        // Pass both :username and :email explicitly in the array
        $stmt = $pdo->prepare("SELECT user_id, username, password, role FROM users WHERE username = :username OR email = :email LIMIT 1");
        $stmt->execute([
            'username' => $username,
            'email'    => $username
        ]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Login successful
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['user_role'] = $user['role'];

            set_flash_message('success', 'Welcome back, ' . $user['username'] . '!');
            header("Location: ../admin/dashboard.php");
            exit();
        } else {
            set_flash_message('danger', 'Invalid username or password.');
            header("Location: ../admin/index.php");
            exit();
        }
    } catch (PDOException $e) {
        set_flash_message('danger', 'Database Error: ' . $e->getMessage());
        header("Location: ../admin/index.php");
        exit();
    }
} else {
    header("Location: ../admin/index.php");
    exit();
}