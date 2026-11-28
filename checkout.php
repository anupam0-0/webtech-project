<?php
/**
 * Checkout Page
 *
 * Shows an order summary with all cart items and totals.
 * Requires the user to be logged in and to have items in cart.
 * The user enters a shipping address and submits to place the order.
 *
 * @package F1Store\Pages
 */

require_once "config/database.php";
require_once "config/constants.php";
require_once "helpers/auth_helper.php";
require_once "helpers/cart_helper.php";
session_start();

/* Redirect to login if not authenticated */
requireLogin();

/* ------------------------------------------------------------------ */
/*  Build cart data                                                     */
/* ------------------------------------------------------------------ */

$products   = getCartProducts($conn);
$totalPrice = calculateCartTotal($products);

/* Prevent checkout on an empty cart */
if (empty($products)) {
    die("<p>Your cart is empty. <a href='index.php'>Shop Now</a></p>");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout — <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/checkout.css">
</head>

<body>
    <?php include "includes/header.php"; ?>

    <main class="checkout-page">
        <h2>Checkout</h2>

        <form action="handlers/order_place.php" method="POST" class="checkout-form">

            <!-- Order summary table -->
            <table class="checkout-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product):
                        $lineTotal = $product["price"] * $product["quantity"];
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($product["name"]); ?></td>
                            <td><?php echo $product["quantity"]; ?></td>
                            <td><?php echo CURRENCY_SYMBOL . ' ' . $lineTotal; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Shipping & submit -->
            <div class="checkout-details">
                <h3>Total Price: <?php echo CURRENCY_SYMBOL . ' ' . $totalPrice; ?></h3>

                <label for="address">Shipping Address:</label>
                <input type="text" id="address" name="address" required placeholder="Enter your full address">

                <button type="submit" class="btn btn--place-order">Place Order</button>
            </div>

        </form>
    </main>
</body>

</html>
