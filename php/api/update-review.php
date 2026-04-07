<?php
require_once __DIR__ . '/../config.php';

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../admin.php');
    exit;
}

// Must be admin
if (!is_admin()) {
    header('Location: ../admin.php');
    exit;
}

$id = $_POST['id'] ?? '';
$status = $_POST['status'] ?? '';

if (empty($id) || !in_array($status, ['approved', 'rejected'])) {
    header('Location: ../admin.php?error=' . urlencode('Невірні дані.'));
    exit;
}

if (update_review_status($id, $status)) {
    header('Location: ../admin.php?msg=' . urlencode('Статус оновлено'));
} else {
    header('Location: ../admin.php?error=' . urlencode('Помилка при оновленні.'));
}
exit;
