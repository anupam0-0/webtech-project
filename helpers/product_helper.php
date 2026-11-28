<?php
/**
 * Product Helper Functions
 *
 * Query helpers for retrieving products, collections, and reviews
 * using MySQLi prepared statements.
 *
 * @package F1Store\Helpers
 */

/**
 * Fetch products filtered by brand with an optional limit.
 *
 * @param  mysqli  $conn   Active database connection.
 * @param  string  $brand  Brand slug (e.g. "ferrari").
 * @param  int     $limit  Maximum number of products to return.
 * @return array   Array of product associative arrays.
 */
function fetchProductsByBrand(mysqli $conn, string $brand, int $limit = 4): array
{
    $stmt = $conn->prepare('SELECT * FROM products WHERE brand = ? LIMIT ?');
    $stmt->bind_param('si', $brand, $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows   = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $rows;
}

/**
 * Fetch products with optional category and brand filters.
 *
 * @param  mysqli  $conn      Active database connection.
 * @param  string  $category  Optional category slug.
 * @param  string  $brand     Optional brand slug.
 * @return array   Array of product associative arrays.
 */
function fetchFilteredProducts(mysqli $conn, string $category = '', string $brand = ''): array
{
    $sql    = 'SELECT * FROM products WHERE 1=1';
    $types  = '';
    $params = [];

    if ($category !== '') {
        $sql     .= ' AND category = ?';
        $types   .= 's';
        $params[] = $category;
    }

    if ($brand !== '') {
        $sql     .= ' AND brand = ?';
        $types   .= 's';
        $params[] = $brand;
    }

    $stmt = $conn->prepare($sql);
    if ($types !== '') {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $rows   = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $rows;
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
    if ($productId <= 0) {
        return null;
    }

    $stmt = $conn->prepare('SELECT * FROM products WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $productId);
    $stmt->execute();
    $result  = $stmt->get_result();
    $product = $result->fetch_assoc() ?: null;
    $stmt->close();

    return $product;
}

/**
 * Fetch multiple products by an array of IDs.
 *
 * @param  mysqli  $conn  Active database connection.
 * @param  array   $ids   Array of product IDs.
 * @return array   Array of product associative arrays.
 */
function fetchProductsByIds(mysqli $conn, array $ids): array
{
    $cleanIds = array_values(array_unique(array_filter(array_map('intval', $ids), static fn(int $id): bool => $id > 0)));
    if (empty($cleanIds)) {
        return [];
    }

    $placeholders = implode(',', array_fill(0, count($cleanIds), '?'));
    $types        = str_repeat('i', count($cleanIds));

    $stmt = $conn->prepare("SELECT * FROM products WHERE id IN ($placeholders)");
    $stmt->bind_param($types, ...$cleanIds);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows   = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $rows;
}

/**
 * Fetch all reviews for a product, joined with user names.
 *
 * @param  mysqli  $conn       Active database connection.
 * @param  int     $productId  Product primary key.
 * @return array   Array of review associative arrays.
 */
function fetchProductReviews(mysqli $conn, int $productId): array
{
    if ($productId <= 0) {
        return [];
    }

    $stmt = $conn->prepare(
        'SELECT users.name, reviews.rating, reviews.review, reviews.review_date
         FROM reviews
         JOIN users ON reviews.user_id = users.id
         WHERE reviews.product_id = ?
         ORDER BY reviews.review_date DESC'
    );
    $stmt->bind_param('i', $productId);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows   = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $rows;
}

/**
 * Fetch all featured collections for the homepage carousel.
 *
 * @param  mysqli  $conn  Active database connection.
 * @return array   Array of collection associative arrays.
 */
function fetchCollections(mysqli $conn): array
{
    $stmt = $conn->prepare('SELECT * FROM collection');
    $stmt->execute();
    $result = $stmt->get_result();
    $rows   = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();

    return $rows;
}
