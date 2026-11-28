<?php
/**
 * Handler: Remove Product from Wishlist
 *
 * Removes a single product ID from the session wishlist array.
 *
 * @package F1Store\Handlers
 */

session_start();

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["product_id"])) {
    $productId = (int) $_POST["product_id"];

    if (isset($_SESSION["wishlist"])) {
        $_SESSION["wishlist"] = array_values(
            array_diff($_SESSION["wishlist"], [$productId])
        );
    }
}

header("Location: ../wishlist.php");
exit();
