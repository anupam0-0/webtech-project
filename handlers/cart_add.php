<?php
/**
 * Handler: Add Item to Cart
 *
 * Receives a product_id and size via POST, then adds (or increments)
 * the item in the session-based cart. Redirects to the cart page.
 *
 * Cart storage format:
 *   $_SESSION["cart"]["<product_id>_<size>"] = [
 *       "id"       => int,
 *       "size"     => string,
 *       "quantity" => int,
 *   ]
 *
 * @package F1Store\Handlers
 */

session_start();

/* Validate required POST fields */
if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["product_id"], $_POST["size"])) {
    header("Location: ../cart.php");
    exit();
}

$productId = (int) $_POST["product_id"];
$size      = $_POST["size"];

/* Initialise the cart if it does not exist yet */
if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

/* Build a composite key: "productId_size" ensures the same product
   in different sizes is stored as separate line items. */
$cartKey = $productId . "_" . $size;

if (isset($_SESSION["cart"][$cartKey])) {
    $_SESSION["cart"][$cartKey]["quantity"]++;
} else {
    $_SESSION["cart"][$cartKey] = [
        "id"       => $productId,
        "size"     => $size,
        "quantity" => 1,
    ];
}

header("Location: ../cart.php");
exit();
