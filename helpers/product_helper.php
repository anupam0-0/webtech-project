<?php
/**
 * Product Helper Functions
 *
 * Query helpers for retrieving products and reviews from the database.
 *
 * @package F1Store\Helpers
 */

/**
 * Fetch products filtered by brand with an optional limit.
 *
 * @param  mysqli  $conn   Active database connection.
 * @param  string  $brand  Brand slug (e.g. "ferrari").
 * @param  int     $limit  Maximum number of products to return.
 * @return mysqli_result
 */
function fetchProductsByBrand(mysqli $conn, string $brand, int $limit = 4): mysqli_result
{
    $brand = $conn->real_escape_string($brand);
    $sql   = "SELECT * FROM products WHERE brand = '$brand' LIMIT $limit";
    return $conn->query($sql);
}

/**
 * Fetch a single product by its ID.
 *
 * @param  mysqli  $conn       Active database connection.
 * @param  int     $productId  Product primary key.
 * @return array|null  Associative array of the product, or null if not found.
 */
function fetchProductById(mysqli $conn, int $productId): ?array
{
    $sql    = "SELECT * FROM products WHERE id = $productId";
    $result = $conn->query($sql);

    if ($result->num_rows === 0) {
        return null;
    }

    return $result->fetch_assoc();
}

/**
 * Fetch all reviews for a product, joined with user names.
 *
 * @param  mysqli  $conn       Active database connection.
 * @param  int     $productId  Product primary key.
 * @return mysqli_result
 */
function fetchProductReviews(mysqli $conn, int $productId): mysqli_result
{
    $sql = "SELECT users.name, reviews.rating, reviews.review, reviews.review_date
            FROM reviews
            JOIN users ON reviews.user_id = users.id
            WHERE reviews.product_id = $productId
            ORDER BY reviews.review_date DESC";
    return $conn->query($sql);
}
