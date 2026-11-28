<?php
/**
 * Database Configuration
 *
 * Establishes a MySQLi connection to the application database.
 * Reads credentials from environment variables when available,
 * falling back to local development defaults.
 *
 * @package F1Store\Config
 */

/* ------------------------------------------------------------------ */
/*  Database credentials                                               */
/* ------------------------------------------------------------------ */

$host = getenv('DB_HOST') ?: 'localhost';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : '';
$db   = getenv('DB_NAME') ?: 'ecommerce';

/* ------------------------------------------------------------------ */
/*  Create connection                                                  */
/* ------------------------------------------------------------------ */

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli($host, $user, $pass, $db);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    /* Log full details internally; never expose DB internals to users */
    error_log('Database connection failed: ' . $e->getMessage());
    http_response_code(500);
    die('Service temporarily unavailable. Please try again later.');
}
