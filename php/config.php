<?php
error_reporting(E_ALL & ~E_DEPRECATED);
session_start();

define('DATA_DIR', __DIR__ . '/data');
define('REVIEWS_FILE', DATA_DIR . '/reviews.json');
define('ADMIN_FILE', DATA_DIR . '/admin.json');

/**
 * Read all reviews from JSON file
 */
function get_all_reviews(): array {
    if (!file_exists(REVIEWS_FILE)) {
        return [];
    }
    $data = json_decode(file_get_contents(REVIEWS_FILE), true);
    return is_array($data) ? $data : [];
}

/**
 * Save all reviews to JSON file
 */
function save_reviews(array $reviews): bool {
    return file_put_contents(REVIEWS_FILE, json_encode($reviews, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) !== false;
}

/**
 * Get approved reviews only (for public display)
 */
function get_approved_reviews(): array {
    $reviews = get_all_reviews();
    $approved = array_filter($reviews, fn($r) => $r['status'] === 'approved');
    // Sort by created_at descending
    usort($approved, fn($a, $b) => strtotime($b['created_at']) - strtotime($a['created_at']));
    return array_values($approved);
}

/**
 * Add a new review
 */
function add_review(string $authorName, string $text, int $rating): bool {
    $reviews = get_all_reviews();
    $reviews[] = [
        'id' => bin2hex(random_bytes(16)),
        'author_name' => $authorName,
        'text' => $text,
        'rating' => $rating,
        'status' => 'pending',
        'created_at' => date('c'),
    ];
    return save_reviews($reviews);
}

/**
 * Update review status by ID
 */
function update_review_status(string $id, string $status): bool {
    $reviews = get_all_reviews();
    foreach ($reviews as &$review) {
        if ($review['id'] === $id) {
            $review['status'] = $status;
            return save_reviews($reviews);
        }
    }
    return false;
}

/**
 * Delete review by ID
 */
function delete_review(string $id): bool {
    $reviews = get_all_reviews();
    $reviews = array_filter($reviews, fn($r) => $r['id'] !== $id);
    return save_reviews(array_values($reviews));
}

/**
 * Authenticate admin by email and password
 */
function authenticate_admin(string $email, string $password): bool {
    if (!file_exists(ADMIN_FILE)) {
        return false;
    }
    $admin = json_decode(file_get_contents(ADMIN_FILE), true);
    if (!$admin || !isset($admin['email']) || !isset($admin['password_hash'])) {
        return false;
    }
    return strtolower($email) === strtolower($admin['email']) && password_verify($password, $admin['password_hash']);
}

/**
 * Check if current session user is admin
 */
function is_admin(): bool {
    return isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
}

/**
 * Sanitize output for HTML
 */
function h(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}
