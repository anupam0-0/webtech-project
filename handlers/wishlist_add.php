<?php
/**
 * Handler: Add Product to Wishlist
 *
 * Stores product IDs in $_SESSION["wishlist"] as a simple array.
 * Prevents duplicate entries.
 *
 * @package F1Store\Handlers
 */

session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["product_id"])) {
    $productId = (int) $_POST["product_id"];

    /* Initialise wishlist if it does not exist */
    if (!isset($_SESSION["wishlist"])) {
        $_SESSION["wishlist"] = [];
    }

    /* Only add if not already present */
    if (!in_array($productId, $_SESSION["wishlist"])) {
        $_SESSION["wishlist"][] = $productId;
    }
}

header("Location: ../wishlist.php");
exit();
