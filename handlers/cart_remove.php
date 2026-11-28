<?php
/**
 * Handler: Remove Item from Cart
 *
 * Removes a specific item (by product_id + size composite key)
 * from the session cart, then redirects back to the cart page.
 *
 * @package F1Store\Handlers
 */

session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["product_id"], $_POST["size"])) {
    $cartKey = (int) $_POST["product_id"] . "_" . $_POST["size"];

    if (isset($_SESSION["cart"][$cartKey])) {
        unset($_SESSION["cart"][$cartKey]);
    }
}

header("Location: ../cart.php");
exit();
