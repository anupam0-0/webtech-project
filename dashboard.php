<?php
/**
 * User Dashboard — Order History
 *
 * Shows all past orders for the currently logged-in user,
 * fetched via a prepared statement, plus a CSRF-protected logout button.
 *
 * @package F1Store\Pages
 */

require_once 'config/bootstrap.php';

requireLogin('auth/login.php');

$userId = (int) $_SESSION['user_id'];
$stmt   = $conn->prepare('SELECT id, address, total_price, order_date FROM orders WHERE user_id = ? ORDER BY order_date DESC');
$stmt->bind_param('i', $userId);
$stmt->execute();
$orders = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — <?php echo e(SITE_NAME); ?></title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>

<body>
    <?php include 'includes/header.php'; ?>

    <main class="dashboard-page">

        <div class="dashboard-container">
            <h2>Order History 📜</h2>

            <?php if (isset($_GET['order_success'])): ?>
                <p class="alert alert--success">✅ Order placed successfully!</p>
            <?php endif; ?>

            <?php if (empty($orders)): ?>
                <p>No orders placed yet.</p>
            <?php else: ?>
                <table class="order-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Address</th>
                            <th>Total Price</th>
                            <th>Order Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td>#<?php echo (int) $order['id']; ?></td>
                                <td><?php echo e($order['address']); ?></td>
                                <td><?php echo e(CURRENCY_SYMBOL . ' ' . number_format((float) $order['total_price'], 2)); ?></td>
                                <td><?php echo e($order['order_date']); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <!-- Logout -->
        <div class="logout-container">
            <form action="auth/logout.php" method="POST">
                <?php echo csrfField(); ?>
                <button type="submit" class="btn btn--logout">Logout</button>
            </form>
        </div>

    </main>
</body>

</html>
