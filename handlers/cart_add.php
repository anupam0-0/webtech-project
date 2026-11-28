<?php
/**
 * Handler: Add Item to Cart
 *
 * Receives a product_id and size via POST, verifies CSRF token,
 * validates that the product exists and the size is in the allowlist,
 * then adds (or increments) the item in the session-based cart.
 *
 * @package F1Store\Handlers
 */

require_once '../config/bootstrap.php';
require_once '../helpers/product_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../cart.php');
    exit();
}

verifyCsrfToken();

$productId = (int) ($_POST['product_id'] ?? 0);
$size      = trim((string) ($_POST['size'] ?? ''));

if ($productId <= 0 || !isValidSize($size) || !fetchProductById($conn, $productId)) {
    http_response_code(400);
    die('Invalid product or size selection.');
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cartKey = $productId . '_' . $size;

if (isset($_SESSION['cart'][$cartKey])) {
    $_SESSION['cart'][$cartKey]['quantity']++;
} else {
    $_SESSION['cart'][$cartKey] = [
        'id'       => $productId,
        'size'     => $size,
        'quantity' => 1,
    ];
}

header('Location: ../cart.php');
exit();
