<?php
/**
 * Product Listing Page
 *
 * Displays all products with optional filtering by category and brand.
 * Users click through to the product detail page to select a size
 * before adding to cart.
 *
 * @package F1Store\Pages
 */

require_once "config/database.php";
require_once "config/constants.php";
session_start();

/* ------------------------------------------------------------------ */
/*  Read filter parameters from query string                           */
/* ------------------------------------------------------------------ */

$category = isset($_GET['category']) ? $conn->real_escape_string($_GET['category']) : '';
$brand    = isset($_GET['brand'])    ? $conn->real_escape_string($_GET['brand'])    : '';

/* ------------------------------------------------------------------ */
/*  Build the filtered query                                           */
/* ------------------------------------------------------------------ */

$sql = "SELECT * FROM products WHERE 1";

if ($category) {
    $sql .= " AND category = '$category'";
}
if ($brand) {
    $sql .= " AND brand = '$brand'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products — <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/products.css">
</head>

<body>
    <?php include "includes/header.php"; ?>

    <main class="products-page">

        <h2>Shop Products</h2>

        <!-- ==================== Filter Form ==================== -->
        <form method="GET" action="products.php" class="filter-form">
            <select name="category">
                <option value="">All Categories</option>
                <option value="tshirt"  <?php if ($category === 'tshirt')  echo 'selected'; ?>>T-Shirt</option>
                <option value="cap"     <?php if ($category === 'cap')     echo 'selected'; ?>>Cap</option>
                <option value="jacket"  <?php if ($category === 'jacket')  echo 'selected'; ?>>Jacket</option>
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
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="assets/images/merch/<?php echo $row['image']; ?>" alt="<?php echo htmlspecialchars($row['name']); ?>">
                    <p class="product-card__name"><strong><?php echo htmlspecialchars($row['name']); ?></strong></p>
                    <p class="product-card__price">Price: <?php echo CURRENCY_SYMBOL . $row['price']; ?></p>

                    <!-- Link to detail page so user can select a size -->
                    <div class="product-card__actions">
                        <a href="product.php?id=<?php echo $row['id']; ?>" class="btn btn--add-to-cart">
                            Add to Cart
                        </a>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>

    </main>
</body>

</html>
