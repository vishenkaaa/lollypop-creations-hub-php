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

if (empty($id)) {
    header('Location: ../admin.php?error=' . urlencode('Невірні дані.'));
    exit;
}

if (delete_review($id)) {
    header('Location: ../admin.php?msg=' . urlencode('Відгук видалено'));
} else {
    header('Location: ../admin.php?error=' . urlencode('Помилка при видаленні.'));
}
exit;
