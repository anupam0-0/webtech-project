<?php
/**
 * Wishlist Page
 *
 * Displays all products the user has saved to their session wishlist.
 * Each item can be removed or opened on its product detail page
 * (where the user selects a size to add to cart).
 *
 * @package F1Store\Pages
 */

require_once "config/database.php";
require_once "config/constants.php";
session_start();

/* ------------------------------------------------------------------ */
/*  Fetch wishlist products from the database                          */
/* ------------------------------------------------------------------ */

$wishlistIds = isset($_SESSION["wishlist"]) ? $_SESSION["wishlist"] : [];
$products    = [];

if (!empty($wishlistIds)) {
    $ids    = implode(",", array_map('intval', $wishlistIds));
    $sql    = "SELECT * FROM products WHERE id IN ($ids)";
    $result = $conn->query($sql);

    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wishlist — <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/wishlist.css">
</head>

<body>
    <?php include "includes/header.php"; ?>

    <div class="wishlist-container">
        <h2>Your Wishlist ❤️</h2>

        <?php if (empty($products)): ?>
            <p class="wishlist-empty">Your wishlist is empty.</p>
            <a href="index.php" class="btn btn--continue">Continue Shopping</a>

        <?php else: ?>
            <ul class="wishlist-grid">
                <?php foreach ($products as $product): ?>
                    <li class="wishlist-card">
                        <img src="assets/images/merch/<?php echo $product["image"]; ?>"
                             alt="<?php echo htmlspecialchars($product["name"]); ?>"
                             class="wishlist-card__image">

                        <div class="wishlist-card__details">
                            <span class="wishlist-card__name"><?php echo htmlspecialchars($product["name"]); ?></span>
                            <span class="wishlist-card__price"><?php echo CURRENCY_SYMBOL . ' ' . $product["price"]; ?></span>
                        </div>

                        <div class="wishlist-card__actions">
                            <!-- View / Add to Cart (redirects to product detail for size selection) -->
                            <a href="product.php?id=<?php echo $product['id']; ?>" class="btn btn--select">
                                <svg xmlns="http://www.w3.org/2000/svg" height="16" viewBox="0 0 24 24"
                                     fill="none" stroke="currentColor" stroke-width="2"
                                     stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="8" cy="21" r="1"/>
                                    <circle cx="19" cy="21" r="1"/>
                                    <path d="M2.05 2.05h2l2.66 12.42a2 2 0 0 0 2 1.58h9.78a2 2 0 0 0 1.95-1.57l1.65-7.43H5.12"/>
                                </svg>
                                Select
                            </a>

                            <!-- Remove from wishlist -->
                            <form action="handlers/wishlist_remove.php" method="POST">
                                <input type="hidden" name="product_id" value="<?php echo $product["id"]; ?>">
                                <button type="submit" class="btn btn--remove">Remove</button>
                            </form>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</body>

</html>
