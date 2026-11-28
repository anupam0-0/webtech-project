<?php
/**
 * Handler: Update Cart Item Quantity
 *
 * Increments or decrements the quantity of a specific cart item.
 * Verifies CSRF token and validates product_id, size, and action.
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
$action    = (string) ($_POST['action'] ?? '');

if ($productId <= 0 || !isValidSize($size) || !in_array($action, ['increment', 'decrement'], true)) {
    header('Location: ../cart.php');
    exit();
}

$cartKey = $productId . '_' . $size;

if (isset($_SESSION['cart'][$cartKey])) {
    if ($action === 'increment') {
        $_SESSION['cart'][$cartKey]['quantity']++;
    } elseif ($action === 'decrement') {
        if ($_SESSION['cart'][$cartKey]['quantity'] > 1) {
            $_SESSION['cart'][$cartKey]['quantity']--;
        } else {
            unset($_SESSION['cart'][$cartKey]);
        }
    }
}

header('Location: ../cart.php');
exit();
