<?php
require_once __DIR__ . '/../config.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    header('Location: ../admin.php?error=' . urlencode('Введіть email та пароль.'));
    exit;
}

// Authenticate locally
if (authenticate_admin($email, $password)) {
    $_SESSION['is_admin'] = true;
    $_SESSION['user_email'] = $email;
    header('Location: ../admin.php');
} else {
    header('Location: ../admin.php?error=' . urlencode('Невірний email або пароль.'));
}
exit;
