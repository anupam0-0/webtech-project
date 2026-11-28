<?php
/**
 * Cart Helper Functions
 *
 * Reusable functions for retrieving and manipulating the
 * session-based shopping cart using prepared statements.
 *
 * @package F1Store\Helpers
 */

/**
 * Build an array of full product records from the session cart.
 *
 * Each returned element contains all product columns from the DB
 * plus two extra keys: "size" and "quantity".
 *
 * @param  mysqli  $conn  Active database connection.
 * @return array   Indexed array of product associative arrays.
 */
function getCartProducts(mysqli $conn): array
{
    $cartItems = isset($_SESSION['cart']) && is_array($_SESSION['cart']) ? $_SESSION['cart'] : [];
    $products  = [];

    if (empty($cartItems)) {
        return $products;
    }

    /* ---- Collect unique positive product IDs from composite cart keys ---- */
    $ids = [];
    foreach (array_keys($cartItems) as $key) {
        $parts     = explode('_', (string) $key, 2);
        $productId = (int) $parts[0];
        if ($productId > 0) {
            $ids[] = $productId;
        }
    }

    $ids = array_values(array_unique($ids));
    if (empty($ids)) {
        return $products;
    }

    /* ---- Fetch matching products with a prepared statement ---- */
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $types        = str_repeat('i', count($ids));

    $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->bind_param($types, ...$ids);
    $stmt->execute();
    $result = $stmt->get_result();

    $fetchedProducts = [];
    while ($row = $result->fetch_assoc()) {
        $fetchedProducts[(int) $row['id']] = $row;
    }
    $stmt->close();

    /* ---- Merge DB data with session cart metadata ---- */
    foreach ($cartItems as $key => $value) {
        $parts     = explode('_', (string) $key, 2);
        $productId = (int) $parts[0];
        $size      = $parts[1] ?? 'default';

        if (isset($fetchedProducts[$productId]) && isset($value['quantity']) && (int) $value['quantity'] > 0) {
            $product             = $fetchedProducts[$productId];
            $product['size']     = $size;
            $product['quantity'] = (int) $value['quantity'];
            $products[]          = $product;
        }
    }

    return $products;
}

/**
 * Calculate the grand total for a list of cart products.
 *
 * @param  array  $products  Products array (each must have "price" and "quantity").
 * @return float  Grand total.
 */
function calculateCartTotal(array $products): float
{
    $total = 0.0;
    foreach ($products as $product) {
        $total += (float) $product['price'] * (int) $product['quantity'];
    }
    return $total;
}
