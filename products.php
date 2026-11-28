<?php
/**
 * Product Listing Page
 *
 * Displays all products with optional filtering by category and brand
 * using prepared statements.
 *
 * @package F1Store\Pages
 */

require_once 'config/bootstrap.php';
require_once 'helpers/product_helper.php';

/* ------------------------------------------------------------------ */
/*  Read & validate filter parameters from query string                */
/* ------------------------------------------------------------------ */

$allowedCategories = ['tshirt', 'cap', 'jacket'];
$allowedBrands     = ['redbull', 'ferrari', 'mclaren', 'mercedes'];

$category = isset($_GET['category']) && in_array($_GET['category'], $allowedCategories, true)
    ? $_GET['category']
    : '';

$brand = isset($_GET['brand']) && in_array($_GET['brand'], $allowedBrands, true)
    ? $_GET['brand']
    : '';

$products = fetchFilteredProducts($conn, $category, $brand);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products — <?php echo e(SITE_NAME); ?></title>
    <link rel="stylesheet" href="assets/css/products.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <main class="products-page">

        <h2>Shop Products</h2>

        <!-- ==================== Filter Form ==================== -->
        <form method="GET" action="products.php" class="filter-form">
            <select name="category">
                <option value="">All Categories</option>
                <option value="tshirt" <?php if ($category === 'tshirt') echo 'selected'; ?>>T-Shirt</option>
                <option value="cap"    <?php if ($category === 'cap')    echo 'selected'; ?>>Cap</option>
                <option value="jacket" <?php if ($category === 'jacket') echo 'selected'; ?>>Jacket</option>
            </select>

            <select name="brand">
                <option value="">All Brands</option>
                <option value="redbull"  <?php if ($brand === 'redbull')  echo 'selected'; ?>>Red Bull</option>
                <option value="ferrari"  <?php if ($brand === 'ferrari')  echo 'selected'; ?>>Ferrari</option>
                <option value="mclaren"  <?php if ($brand === 'mclaren')  echo 'selected'; ?>>McLaren</option>
                <option value="mercedes" <?php if ($brand === 'mercedes') echo 'selected'; ?>>Mercedes</option>
            </select>

            <button type="submit">Filter</button>
        </form>

        <!-- ==================== Product Grid ==================== -->
        <div class="product-grid">
            <?php foreach ($products as $row): ?>
                <div class="product-card">
                    <img src="assets/images/merch/<?php echo e($row['image']); ?>" alt="<?php echo e($row['name']); ?>">
                    <p class="product-card__name"><strong><?php echo e($row['name']); ?></strong></p>
                    <p class="product-card__price">Price: <?php echo e(CURRENCY_SYMBOL . number_format((float) $row['price'], 2)); ?></p>

                    <div class="product-card__actions">
                        <a href="product.php?id=<?php echo (int) $row['id']; ?>" class="btn btn--add-to-cart">
                            Add to Cart
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

    </main>
</body>

</html>
