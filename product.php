<?php
/**
 * Product Detail Page
 *
 * Shows a single product with its image, description, price,
 * size selector, add-to-cart form, add-to-wishlist button,
 * existing reviews, and (for logged-in users) a review submission form.
 *
 * @package F1Store\Pages
 */

require_once "config/database.php";
require_once "config/constants.php";
require_once "helpers/product_helper.php";
session_start();

/* ------------------------------------------------------------------ */
/*  Validate & fetch the product                                       */
/* ------------------------------------------------------------------ */

if (!isset($_GET["id"])) {
    die("Product not found.");
}

$productId = (int) $_GET["id"];
$product   = fetchProductById($conn, $productId);

if (!$product) {
    die("Product not found.");
}

/* Fetch user reviews for this product */
$reviews = fetchProductReviews($conn, $productId);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product["name"]); ?> — <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/product-detail.css">
</head>

<body>
    <?php include "includes/header.php"; ?>

    <section class="product-detail-page">

        <h1><?php echo htmlspecialchars($product["name"]); ?></h1>

        <div class="product-detail">
            <!-- Left column — Product image -->
            <div class="product-detail__image">
                <img src="assets/images/merch/<?php echo $product["image"]; ?>"
                     alt="<?php echo htmlspecialchars($product["name"]); ?>">
            </div>

            <!-- Right column — Info, actions, reviews -->
            <div class="product-detail__info">

                <!-- Wishlist button -->
                <form action="handlers/wishlist_add.php" method="POST">
                    <input type="hidden" name="product_id" value="<?php echo $product["id"]; ?>">
                    <button type="submit" class="btn btn--wishlist">Add to Wishlist ❤️</button>
                </form>

                <p class="product-detail__description"><?php echo htmlspecialchars($product["description"]); ?></p>
                <h3 class="product-detail__price">Price: <?php echo CURRENCY_SYMBOL . ' ' . $product["price"]; ?></h3>

                <!-- Add to Cart form with size selector -->
                <form action="handlers/cart_add.php" method="POST" class="add-to-cart-form">
                    <input type="hidden" name="product_id" value="<?php echo $product["id"]; ?>">

                    <label for="size">Size:</label>
                    <select class="size-select" name="size" id="size" required>
                        <option value="default">Default</option>
                        <option value="s">S</option>
                        <option value="m">M</option>
                        <option value="l">L</option>
                        <option value="xl">XL</option>
                    </select>

                    <button class="btn btn--add-to-cart" type="submit">Add to Cart</button>
                </form>

                <!-- ==================== Reviews Section ==================== -->
                <h3>Reviews</h3>

                <?php if ($reviews->num_rows > 0): ?>
                    <ul class="review-list">
                        <?php while ($row = $reviews->fetch_assoc()): ?>
                            <li class="review-item">
                                <strong><?php echo htmlspecialchars($row["name"]); ?></strong>
                                ⭐<?php echo $row["rating"]; ?>/5<br>
                                <?php echo htmlspecialchars($row["review"]); ?><br>
                                <small><?php echo $row["review_date"]; ?></small>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                <?php else: ?>
                    <p>No reviews yet. Be the first to review!</p>
                <?php endif; ?>

                <!-- Review form (visible only to logged-in users) -->
                <?php if (isset($_SESSION["user_id"])): ?>
                    <h3>Leave a Review</h3>
                    <form action="handlers/review_add.php" method="POST" class="review-form">
                        <input type="hidden" name="product_id" value="<?php echo $productId; ?>">

                        <label for="rating">Rating (1-5):</label>
                        <select name="rating" id="rating">
                            <option value="1">⭐</option>
                            <option value="2">⭐⭐</option>
                            <option value="3">⭐⭐⭐</option>
                            <option value="4">⭐⭐⭐⭐</option>
                            <option value="5">⭐⭐⭐⭐⭐</option>
                        </select>

                        <label for="review">Review:</label>
                        <textarea name="review" id="review" cols="30" rows="6" required></textarea>
                        <button type="submit" class="btn">Submit Review</button>
                    </form>
                <?php endif; ?>

                <a href="index.php" class="back-link">← Back to Home</a>
            </div>
        </div>

    </section>
</body>

</html>
