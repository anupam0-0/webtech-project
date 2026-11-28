<?php
/**
 * Handler: Place an Order
 *
 * Processes the checkout form submission:
 *   1. Validates authentication and cart contents.
 *   2. Calculates the total price from current DB prices.
 *   3. Inserts a row into `orders`.
 *   4. Inserts rows into `order_items` for each line item.
 *   5. Clears the session cart.
 *   6. Redirects to the dashboard with a success flag.
 *
 * @package F1Store\Handlers
 */

require_once "../config/database.php";
require_once "../helpers/auth_helper.php";
session_start();

/* Ensure the user is logged in */
requireLogin("../auth/login.php");

/* Only accept POST requests with an address */
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["address"])) {
    die("Invalid request.");
}

$userId  = (int) $_SESSION["user_id"];
$address = $conn->real_escape_string(trim($_POST["address"]));

/* ------------------------------------------------------------------ */
/*  Retrieve cart items                                                 */
/* ------------------------------------------------------------------ */

$cartItems = isset($_SESSION["cart"]) ? $_SESSION["cart"] : [];

if (empty($cartItems)) {
    die("Your cart is empty.");
}

/* ------------------------------------------------------------------ */
/*  Calculate totals from current DB prices                            */
/* ------------------------------------------------------------------ */

$totalPrice    = 0;
$lineItems     = [];   // Collected for bulk insert

foreach ($cartItems as $key => $item) {
    $parts     = explode("_", $key);
    $productId = (int) $parts[0];
    $size      = $parts[1];
    $quantity  = (int) $item["quantity"];

    $result = $conn->query("SELECT price FROM products WHERE id = $productId");

    if ($row = $result->fetch_assoc()) {
        $price      = (float) $row["price"];
        $totalPrice += $price * $quantity;
        $lineItems[] = [
            "product_id" => $productId,
            "size"       => $size,
            "quantity"   => $quantity,
            "price"      => $price,
        ];
    }
}

/* ------------------------------------------------------------------ */
/*  Persist the order                                                  */
/* ------------------------------------------------------------------ */

$orderSql = "INSERT INTO orders (user_id, address, total_price)
             VALUES ($userId, '$address', $totalPrice)";

if ($conn->query($orderSql) === true) {
    $orderId = $conn->insert_id;

    /* Insert each line item */
    foreach ($lineItems as $item) {
        $escapedSize = $conn->real_escape_string($item["size"]);
        $conn->query(
            "INSERT INTO order_items (order_id, product_id, size, quantity, price)
             VALUES ($orderId, {$item['product_id']}, '$escapedSize', {$item['quantity']}, {$item['price']})"
        );
    }

    /* Clear the cart after successful order */
    unset($_SESSION["cart"]);

    header("Location: ../dashboard.php?order_success=1");
    exit();
} else {
    echo "Error placing order: " . $conn->error;
}
