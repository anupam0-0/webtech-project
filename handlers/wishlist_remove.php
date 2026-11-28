<?php
/**
 * Handler: Remove Product from Wishlist
 *
 * Verifies CSRF token and removes a product ID from the session wishlist.
 *
 * @package F1Store\Handlers
 */

require_once '../config/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../wishlist.php');
    exit();
}

verifyCsrfToken();

$productId = (int) ($_POST['product_id'] ?? 0);

if ($productId > 0 && isset($_SESSION['wishlist']) && is_array($_SESSION['wishlist'])) {
    $_SESSION['wishlist'] = array_values(
        array_diff($_SESSION['wishlist'], [$productId])
    );
}

header('Location: ../wishlist.php');
exit();
