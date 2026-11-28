<?php
/**
 * Cart Helper Functions
 *
 * Reusable functions for retrieving and manipulating the
 * session-based shopping cart. Extracted from cart_view.php and
 * checkout.php to eliminate code duplication.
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
    $cartItems = isset($_SESSION["cart"]) ? $_SESSION["cart"] : [];
    $products  = [];

    if (empty($cartItems)) {
        return $products;
    }

    /* ---- Collect unique product IDs from composite cart keys ---- */
    $ids = [];
    foreach (array_keys($cartItems) as $key) {
        $parts = explode("_", $key);   // e.g. "6_m" → ["6", "m"]
        $ids[] = (int) $parts[0];
    }
    $ids    = array_unique($ids);
    $idList = implode(",", $ids);

    /* ---- Fetch matching products in one query ---- */
    $sql    = "SELECT * FROM products WHERE id IN ($idList)";
    $result = $conn->query($sql);

    $fetchedProducts = [];
    while ($row = $result->fetch_assoc()) {
        $fetchedProducts[$row["id"]] = $row;
    }

    /* ---- Merge DB data with session cart metadata ---- */
    foreach ($cartItems as $key => $value) {
        $parts     = explode("_", $key);
        $productId = (int) $parts[0];
        $size      = $parts[1];

        if (isset($fetchedProducts[$productId])) {
            $product             = $fetchedProducts[$productId];
            $product["size"]     = $size;
            $product["quantity"] = $value["quantity"];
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
    $total = 0;
    foreach ($products as $product) {
        $total += (float) $product["price"] * (int) $product["quantity"];
    }
    return $total;
}
