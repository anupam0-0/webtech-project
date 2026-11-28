<?php
/**
 * Checkout Page
 *
 * Shows an order summary with all cart items and totals.
 * Requires the user to be logged in and to have items in cart.
 *
 * @package F1Store\Pages
 */

require_once 'config/bootstrap.php';
require_once 'helpers/cart_helper.php';

requireLogin('auth/login.php');

$products   = getCartProducts($conn);
$totalPrice = calculateCartTotal($products);

if (empty($products)) {
    die("<p>Your cart is empty. <a href='index.php'>Shop Now</a></p>");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout — <?php echo e(SITE_NAME); ?></title>
    <link rel="stylesheet" href="assets/css/checkout.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <main class="checkout-page">
        <h2>Checkout</h2>

        <form action="handlers/order_place.php" method="POST" class="checkout-form">
            <?php echo csrfField(); ?>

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
                        $lineTotal = (float) $product['price'] * (int) $product['quantity'];
                    ?>
                        <tr>
                            <td><?php echo e($product['name']); ?></td>
                            <td><?php echo (int) $product['quantity']; ?></td>
                            <td><?php echo e(CURRENCY_SYMBOL . ' ' . number_format($lineTotal, 2)); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <!-- Shipping & submit -->
            <div class="checkout-details">
                <h3>Total Price: <?php echo e(CURRENCY_SYMBOL . ' ' . number_format($totalPrice, 2)); ?></h3>

                <label for="address">Shipping Address:</label>
                <input type="text" id="address" name="address" required maxlength="255" placeholder="Enter your full address">

                <button type="submit" class="btn btn--place-order">Place Order</button>
            </div>

        </form>
    </main>
</body>

</html>
