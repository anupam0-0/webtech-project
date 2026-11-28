<?php
/**
 * Shopping Cart Page
 *
 * Displays the contents of the user's session-based cart,
 * allowing CSRF-protected quantity adjustments and item removal.
 *
 * @package F1Store\Pages
 */

require_once 'config/bootstrap.php';
require_once 'helpers/cart_helper.php';

$products   = getCartProducts($conn);
$totalPrice = calculateCartTotal($products);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart — <?php echo e(SITE_NAME); ?></title>
    <link rel="stylesheet" href="assets/css/cart.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <main class="cart-page">

        <h1>Your Shopping Cart</h1>

        <div class="cart-container">

            <?php if (empty($products)): ?>
                <p class="cart-empty">Your cart is empty.</p>
                <a href="index.php" class="cart-empty__link">Continue Shopping</a>

            <?php else: ?>
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Size</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product):
                            $lineTotal = (float) $product['price'] * (int) $product['quantity'];
                        ?>
                            <tr class="cart-table__row">
                                <td class="cart-table__image">
                                    <img src="assets/images/merch/<?php echo e($product['image']); ?>"
                                         alt="<?php echo e($product['name']); ?>">
                                </td>
                                <td><?php echo e($product['name']); ?></td>
                                <td><?php echo e(CURRENCY_SYMBOL . ' ' . number_format((float) $product['price'], 2)); ?></td>
                                <td><?php echo e(strtoupper($product['size'])); ?></td>

                                <!-- Quantity adjustment controls -->
                                <td class="cart-table__quantity">
                                    <form action="handlers/cart_update.php" method="POST">
                                        <?php echo csrfField(); ?>
                                        <input type="hidden" name="product_id" value="<?php echo (int) $product['id']; ?>">
                                        <input type="hidden" name="size"       value="<?php echo e($product['size']); ?>">
                                        <button type="submit" name="action" value="decrement">−</button>
                                    </form>

                                    <span><?php echo (int) $product['quantity']; ?></span>

                                    <form action="handlers/cart_update.php" method="POST">
                                        <?php echo csrfField(); ?>
                                        <input type="hidden" name="product_id" value="<?php echo (int) $product['id']; ?>">
                                        <input type="hidden" name="size"       value="<?php echo e($product['size']); ?>">
                                        <button type="submit" name="action" value="increment">+</button>
                                    </form>
                                </td>

                                <td><?php echo e(CURRENCY_SYMBOL . ' ' . number_format($lineTotal, 2)); ?></td>

                                <!-- Remove item -->
                                <td>
                                    <form action="handlers/cart_remove.php" method="POST">
                                        <?php echo csrfField(); ?>
                                        <input type="hidden" name="product_id" value="<?php echo (int) $product['id']; ?>">
                                        <input type="hidden" name="size"       value="<?php echo e($product['size']); ?>">
                                        <button type="submit" class="btn btn--remove">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <!-- Cart summary -->
                <div class="cart-summary">
                    <div class="cart-summary__total">
                        <h3>Total:</h3>
                        <h3><?php echo e(CURRENCY_SYMBOL . ' ' . number_format($totalPrice, 2)); ?></h3>
                    </div>
                    <div class="cart-summary__actions">
                        <a href="checkout.php" class="btn btn--checkout">Proceed to Checkout</a>
                        <a href="index.php" class="btn btn--continue">Continue Shopping</a>
                    </div>
                </div>

            <?php endif; ?>

        </div>
    </main>
</body>

</html>
