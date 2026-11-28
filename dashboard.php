<?php
/**
 * User Dashboard — Order History
 *
 * Shows all past orders for the currently logged-in user,
 * sorted by most recent first. Also provides a logout button.
 *
 * @package F1Store\Pages
 */

require_once "config/database.php";
require_once "config/constants.php";
require_once "helpers/auth_helper.php";
session_start();

/* Redirect to login if not authenticated */
requireLogin();

/* ------------------------------------------------------------------ */
/*  Fetch order history                                                */
/* ------------------------------------------------------------------ */

$userId = (int) $_SESSION["user_id"];
$sql    = "SELECT * FROM orders WHERE user_id = $userId ORDER BY order_date DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="assets/css/dashboard.css">
</head>

<body>
    <?php include "includes/header.php"; ?>

    <main class="dashboard-page">

        <div class="dashboard-container">
            <h2>Order History 📜</h2>

            <!-- Success message after order placement -->
            <?php if (isset($_GET["order_success"])): ?>
                <p class="alert alert--success">✅ Order placed successfully!</p>
            <?php endif; ?>

            <?php if ($result->num_rows === 0): ?>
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
                        <?php while ($order = $result->fetch_assoc()): ?>
                            <tr>
                                <td>#<?php echo $order["id"]; ?></td>
                                <td><?php echo htmlspecialchars($order["address"]); ?></td>
                                <td><?php echo CURRENCY_SYMBOL . ' ' . $order["total_price"]; ?></td>
                                <td><?php echo $order["order_date"]; ?></td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>

        <!-- Logout -->
        <div class="logout-container">
            <form action="auth/logout.php" method="POST">
                <button type="submit" class="btn btn--logout">Logout</button>
            </form>
        </div>

    </main>
</body>

</html>
