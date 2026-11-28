<?php
/**
 * Homepage — F1 Store
 *
 * Displays the hero banner, category navigation, featured collections
 * carousel, and product grids for each brand (Ferrari, Mercedes, Red Bull).
 *
 * @package F1Store\Pages
 */

require_once "config/database.php";
require_once "config/constants.php";
require_once "helpers/product_helper.php";
session_start();

/* ------------------------------------------------------------------ */
/*  Fetch data for the homepage                                        */
/* ------------------------------------------------------------------ */

/* Featured collections (horizontal scroll) */
$collectionResult = $conn->query("SELECT * FROM collection");

/* Brand-specific product grids (4 items each) */
$ferrariProducts  = fetchProductsByBrand($conn, "ferrari");
$mercedesProducts = fetchProductsByBrand($conn, "mercedes");
$redbullProducts  = fetchProductsByBrand($conn, "redbull");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/home.css">
</head>

<body>
    <?php include "includes/header.php"; ?>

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
        <?php while ($row = $collectionResult->fetch_assoc()): ?>
            <div class="collection-card">
                <a href="products.php">
                    <img src="assets/images/collection/<?php echo $row['image']; ?>"
                         alt="<?php echo htmlspecialchars($row['name']); ?>">
                </a>
            </div>
        <?php endwhile; ?>
    </section>

    <!-- ==================== Shop by Teams Banner ==================== -->
    <section class="teams-banner">
        <a href="products.php">
            <img class="teams-banner__image" src="assets/images/shopbyteams2.png" alt="Shop by F1 Teams">
        </a>
    </section>

    <!-- ==================== Brand Product Grids ==================== -->
    <section class="brand-grids">

        <!-- Ferrari -->
        <h2 class="brand-grids__title">Ferrari Collection</h2>
        <div class="product-row">
            <?php while ($row = $ferrariProducts->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="assets/images/merch/<?php echo $row['image']; ?>" alt="Ferrari Product">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p class="product-card__price"><?php echo CURRENCY_SYMBOL . ' ' . $row['price']; ?></p>
                    <a href="product.php?id=<?php echo $row['id']; ?>">View Details</a>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Mercedes -->
        <h2 class="brand-grids__title">Mercedes Collection</h2>
        <div class="product-row">
            <?php while ($row = $mercedesProducts->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="assets/images/merch/<?php echo $row['image']; ?>" alt="Mercedes Product">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p class="product-card__price"><?php echo CURRENCY_SYMBOL . ' ' . $row['price']; ?></p>
                    <a href="product.php?id=<?php echo $row['id']; ?>">View Details</a>
                </div>
            <?php endwhile; ?>
        </div>

        <!-- Red Bull -->
        <h2 class="brand-grids__title">Red Bull Collection</h2>
        <div class="product-row">
            <?php while ($row = $redbullProducts->fetch_assoc()): ?>
                <div class="product-card">
                    <img src="assets/images/merch/<?php echo $row['image']; ?>" alt="Red Bull Product">
                    <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                    <p class="product-card__price"><?php echo CURRENCY_SYMBOL . ' ' . $row['price']; ?></p>
                    <a href="product.php?id=<?php echo $row['id']; ?>">View Details</a>
                </div>
            <?php endwhile; ?>
        </div>

    </section>

    <?php include "includes/footer.php"; ?>
</body>

</html>
