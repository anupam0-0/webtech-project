<?php
/**
 * Homepage — F1 Store
 *
 * Displays the hero banner, category navigation, featured collections
 * carousel, and product grids for each brand (Ferrari, Mercedes, Red Bull).
 *
 * @package F1Store\Pages
 */

require_once 'config/bootstrap.php';
require_once 'helpers/product_helper.php';

/* ------------------------------------------------------------------ */
/*  Fetch data for the homepage                                        */
/* ------------------------------------------------------------------ */

$collections      = fetchCollections($conn);
$ferrariProducts  = fetchProductsByBrand($conn, 'ferrari');
$mercedesProducts = fetchProductsByBrand($conn, 'mercedes');
$redbullProducts  = fetchProductsByBrand($conn, 'redbull');

$brandSections = [
    'Ferrari Collection'  => $ferrariProducts,
    'Mercedes Collection' => $mercedesProducts,
    'Red Bull Collection' => $redbullProducts,
];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e(SITE_NAME); ?></title>
    <link rel="stylesheet" href="assets/css/home.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <!-- ==================== Hero Banner ==================== -->
    <section class="hero-banner">
        <img class="hero-banner__image" src="assets/images/redbull-banner.png" alt="F1 Hero Banner">
        <div class="hero-banner__content">
            <h1>Your Ultimate Pit Stop for F1 Gear!</h1>
            <a href="products.php" class="btn btn--primary">Shop Now</a>
        </div>
    </section>

    <!-- ==================== Category Navigation ==================== -->
    <nav class="category-bar">
        <a href="products.php">Shop by Team</a>
        <a href="products.php">Shop by Driver</a>
        <a href="products.php">Men</a>
        <a href="products.php">Women</a>
        <a href="products.php">Kids</a>
        <a href="products.php">Headwear</a>
        <a href="products.php">Collectibles</a>
    </nav>

    <!-- ==================== Collections Carousel ==================== -->
    <section class="collections-row">
        <?php foreach ($collections as $collection): ?>
            <div class="collection-card">
                <a href="products.php">
                    <img src="assets/images/collection/<?php echo e($collection['image']); ?>"
                         alt="<?php echo e($collection['name']); ?>">
                </a>
            </div>
        <?php endforeach; ?>
    </section>

    <!-- ==================== Shop by Teams Banner ==================== -->
    <section class="teams-banner">
        <a href="products.php">
            <img class="teams-banner__image" src="assets/images/shopbyteams2.png" alt="Shop by F1 Teams">
        </a>
    </section>

    <!-- ==================== Brand Product Grids ==================== -->
    <section class="brand-grids">
        <?php foreach ($brandSections as $sectionTitle => $brandProducts): ?>
            <h2 class="brand-grids__title"><?php echo e($sectionTitle); ?></h2>
            <div class="product-row">
                <?php foreach ($brandProducts as $row): ?>
                    <div class="product-card">
                        <img src="assets/images/merch/<?php echo e($row['image']); ?>" alt="<?php echo e($row['name']); ?>">
                        <h3><?php echo e($row['name']); ?></h3>
                        <p class="product-card__price"><?php echo e(CURRENCY_SYMBOL . ' ' . number_format((float) $row['price'], 2)); ?></p>
                        <a href="product.php?id=<?php echo (int) $row['id']; ?>">View Details</a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </section>

    <?php include 'includes/footer.php'; ?>
</body>

</html>
