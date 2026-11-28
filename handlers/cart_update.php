<?php
/**
 * Handler: Update Cart Item Quantity
 *
 * Increments or decrements the quantity of a specific cart item.
 * If the quantity reaches zero the item is removed entirely.
 *
 * Expected POST params: product_id, size, action (increment|decrement).
 *
 * @package F1Store\Handlers
 */

session_start();

/* Validate required POST fields */
if ($_SERVER["REQUEST_METHOD"] !== "POST"
    || !isset($_POST["product_id"], $_POST["size"], $_POST["action"])) {
    header("Location: ../cart.php");
    exit();
}

$productId = (int) $_POST["product_id"];
$size      = $_POST["size"];
$action    = $_POST["action"];

/* Build the same composite key used when adding to cart */
$cartKey = $productId . "_" . $size;

if (isset($_SESSION["cart"][$cartKey])) {
    if ($action === "increment") {
        $_SESSION["cart"][$cartKey]["quantity"]++;
    } elseif ($action === "decrement") {
        if ($_SESSION["cart"][$cartKey]["quantity"] > 1) {
            $_SESSION["cart"][$cartKey]["quantity"]--;
        } else {
            /* Remove the item when quantity drops to zero */
            unset($_SESSION["cart"][$cartKey]);
        }
    }
}

header("Location: ../cart.php");
exit();
