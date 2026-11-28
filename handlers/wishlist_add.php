<?php
/**
 * Handler: Add Product to Wishlist
 *
 * Verifies CSRF token, validates product existence, and stores
 * the product ID in $_SESSION["wishlist"] without duplicates.
 *
 * @package F1Store\Handlers
 */

require_once '../config/bootstrap.php';
require_once '../helpers/product_helper.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../wishlist.php');
    exit();
}

verifyCsrfToken();

$productId = (int) ($_POST['product_id'] ?? 0);

if ($productId <= 0 || !fetchProductById($conn, $productId)) {
    http_response_code(400);
    die('Invalid product.');
}

if (!isset($_SESSION['wishlist']) || !is_array($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = [];
}

if (!in_array($productId, $_SESSION['wishlist'], true)) {
    $_SESSION['wishlist'][] = $productId;
}

header('Location: ../wishlist.php');
exit();
