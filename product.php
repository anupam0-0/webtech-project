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

require_once 'config/bootstrap.php';
require_once 'helpers/product_helper.php';

/* ------------------------------------------------------------------ */
/*  Validate & fetch the product                                       */
/* ------------------------------------------------------------------ */

$productId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$product   = fetchProductById($conn, $productId);

if (!$product) {
    http_response_code(404);
    die('Product not found.');
}

$reviews = fetchProductReviews($conn, $productId);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($product['name']); ?> — <?php echo e(SITE_NAME); ?></title>
    <link rel="stylesheet" href="assets/css/product-detail.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <section class="product-detail-page">

        <h1><?php echo e($product['name']); ?></h1>

        <div class="product-detail">
            <!-- Left column — Product image -->
            <div class="product-detail__image">
                <img src="assets/images/merch/<?php echo e($product['image']); ?>"
                     alt="<?php echo e($product['name']); ?>">
            </div>

            <!-- Right column — Info, actions, reviews -->
            <div class="product-detail__info">

                <!-- Wishlist button -->
                <form action="handlers/wishlist_add.php" method="POST">
                    <?php echo csrfField(); ?>
                    <input type="hidden" name="product_id" value="<?php echo (int) $product['id']; ?>">
                    <button type="submit" class="btn btn--wishlist">Add to Wishlist ❤️</button>
                </form>

                <p class="product-detail__description"><?php echo e($product['description']); ?></p>
                <h3 class="product-detail__price">Price: <?php echo e(CURRENCY_SYMBOL . ' ' . number_format((float) $product['price'], 2)); ?></h3>

                <!-- Add to Cart form with size selector -->
                <form action="handlers/cart_add.php" method="POST" class="add-to-cart-form">
                    <?php echo csrfField(); ?>
                    <input type="hidden" name="product_id" value="<?php echo (int) $product['id']; ?>">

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

                <?php if (!empty($reviews)): ?>
                    <ul class="review-list">
                        <?php foreach ($reviews as $row): ?>
                            <li class="review-item">
                                <strong><?php echo e($row['name']); ?></strong>
                                ⭐<?php echo (int) $row['rating']; ?>/5<br>
                                <?php echo e($row['review']); ?><br>
                                <small><?php echo e($row['review_date']); ?></small>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p>No reviews yet. Be the first to review!</p>
                <?php endif; ?>

                <!-- Review form (visible only to logged-in users) -->
                <?php if (isLoggedIn()): ?>
                    <h3>Leave a Review</h3>
                    <form action="handlers/review_add.php" method="POST" class="review-form">
                        <?php echo csrfField(); ?>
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
                        <textarea name="review" id="review" cols="30" rows="6" required maxlength="2000"></textarea>
                        <button type="submit" class="btn">Submit Review</button>
                    </form>
                <?php endif; ?>

                <a href="index.php" class="back-link">← Back to Home</a>
            </div>
        </div>

    </section>
</body>

</html>
