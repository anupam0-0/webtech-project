<?php
/**
 * Handler: Remove Item from Cart
 *
 * Verifies CSRF token and removes a specific item (by product_id + size)
 * from the session cart, then redirects back to the cart page.
 *
 * @package F1Store\Handlers
 */

require_once '../config/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../cart.php');
    exit();
}

verifyCsrfToken();

$productId = (int) ($_POST['product_id'] ?? 0);
$size      = trim((string) ($_POST['size'] ?? ''));

if ($productId > 0 && isValidSize($size)) {
    $cartKey = $productId . '_' . $size;
    unset($_SESSION['cart'][$cartKey]);
}

header('Location: ../cart.php');
exit();
