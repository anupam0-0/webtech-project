<?php
/**
 * Handler: Submit a Product Review
 *
 * Inserts a new review for a product. Requires the user to be
 * logged in (user_id is taken from the session).
 *
 * Expected POST params: product_id, rating, review.
 *
 * @package F1Store\Handlers
 */

require_once "../config/database.php";
session_start();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../index.php");
    exit();
}

/* Ensure the user is logged in */
if (!isset($_SESSION["user_id"])) {
    die("You must be logged in to submit a review.");
}

$userId    = (int) $_SESSION["user_id"];
$productId = (int) $_POST["product_id"];
$rating    = (int) $_POST["rating"];
$review    = $conn->real_escape_string(trim($_POST["review"]));

$sql = "INSERT INTO reviews (user_id, product_id, rating, review)
        VALUES ($userId, $productId, $rating, '$review')";

if ($conn->query($sql) === true) {
    /* Redirect back to the product page */
    header("Location: ../product.php?id=$productId");
    exit();
} else {
    echo "Error submitting review: " . $conn->error;
}
