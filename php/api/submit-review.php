<?php
require_once __DIR__ . '/../config.php';

header('Content-Type: application/json');

// Only accept POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

// Parse JSON body
$input = json_decode(file_get_contents('php://input'), true);

$authorName = trim($input['author_name'] ?? '');
$text = trim($input['text'] ?? '');
$rating = intval($input['rating'] ?? 0);

// Validate
if (empty($authorName) || empty($text) || $rating < 1 || $rating > 5) {
    echo json_encode(['success' => false, 'error' => 'Заповніть усі поля та поставте оцінку.']);
    exit;
}

// Save locally
if (add_review($authorName, $text, $rating)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Помилка при збереженні.']);
}
