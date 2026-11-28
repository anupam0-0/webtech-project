<?php
/**
 * Handler: Submit a Product Review
 *
 * Verifies authentication, CSRF token, product existence, and rating bounds,
 * then inserts the review via a prepared statement.
 *
 * @package F1Store\Handlers
 */

require_once '../config/bootstrap.php';
require_once '../helpers/product_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit();
}

requireLogin('../auth/login.php');
verifyCsrfToken();

$userId    = (int) $_SESSION['user_id'];
$productId = (int) ($_POST['product_id'] ?? 0);
$rating    = (int) ($_POST['rating'] ?? 0);
$review    = trim((string) ($_POST['review'] ?? ''));

if ($productId <= 0 || !fetchProductById($conn, $productId)) {
    http_response_code(400);
    die('Invalid product.');
}

if ($rating < 1 || $rating > 5 || $review === '' || mb_strlen($review) > 2000) {
    http_response_code(400);
    die('Please provide a rating between 1 and 5 and a review (max 2000 characters).');
}

$stmt = $conn->prepare('INSERT INTO reviews (user_id, product_id, rating, review) VALUES (?, ?, ?, ?)');
$stmt->bind_param('iiis', $userId, $productId, $rating, $review);

if ($stmt->execute()) {
    $stmt->close();
    header('Location: ../product.php?id=' . $productId);
    exit();
}

error_log('Review submission failed: ' . $stmt->error);
$stmt->close();
http_response_code(500);
die('Unable to submit review. Please try again later.');
