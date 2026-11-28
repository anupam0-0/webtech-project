<?php
/**
 * Handler: Place an Order
 *
 * Processes the checkout form submission inside a database transaction:
 *   1. Verifies authentication and CSRF token.
 *   2. Validates shipping address and cart contents.
 *   3. Fetches authoritative prices from the DB via prepared statements.
 *   4. Inserts `orders` and `order_items` atomically.
 *   5. Clears the session cart and redirects to the dashboard.
 *
 * @package F1Store\Handlers
 */

require_once '../config/bootstrap.php';
require_once '../helpers/cart_helper.php';

requireLogin('../auth/login.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    die('Invalid request method.');
}

verifyCsrfToken();

$userId  = (int) $_SESSION['user_id'];
$address = trim((string) ($_POST['address'] ?? ''));

if ($address === '' || mb_strlen($address) > 255) {
    http_response_code(400);
    die('Please provide a valid shipping address (max 255 characters).');
}

/* ------------------------------------------------------------------ */
/*  Fetch authoritative product records for the cart                   */
/* ------------------------------------------------------------------ */

$cartProducts = getCartProducts($conn);

if (empty($cartProducts)) {
    http_response_code(400);
    die('Your cart is empty.');
}

$totalPrice = calculateCartTotal($cartProducts);

/* ------------------------------------------------------------------ */
/*  Persist order & line items atomically in a transaction             */
/* ------------------------------------------------------------------ */

try {
    $conn->begin_transaction();

    $orderStmt = $conn->prepare('INSERT INTO orders (user_id, address, total_price) VALUES (?, ?, ?)');
    $orderStmt->bind_param('isd', $userId, $address, $totalPrice);
    $orderStmt->execute();
    $orderId = (int) $conn->insert_id;
    $orderStmt->close();

    $itemStmt = $conn->prepare(
        'INSERT INTO order_items (order_id, product_id, size, quantity, price) VALUES (?, ?, ?, ?, ?)'
    );

    foreach ($cartProducts as $item) {
        $productId = (int) $item['id'];
        $size      = isValidSize((string) $item['size']) ? (string) $item['size'] : 'default';
        $quantity  = (int) $item['quantity'];
        $price     = (float) $item['price'];

        $itemStmt->bind_param('iisid', $orderId, $productId, $size, $quantity, $price);
        $itemStmt->execute();
    }
    $itemStmt->close();

    $conn->commit();

    /* Clear the cart only after the transaction commits */
    unset($_SESSION['cart']);

    header('Location: ../dashboard.php?order_success=1');
    exit();
} catch (Throwable $e) {
    $conn->rollback();
    error_log('Order placement failed: ' . $e->getMessage());
    http_response_code(500);
    die('Unable to place your order right now. Please try again.');
}
