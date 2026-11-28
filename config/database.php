<?php
/**
 * Database Configuration
 *
 * Establishes a MySQLi connection to the application database.
 * This file should be included once at the top of every entry-point
 * script that needs database access.
 *
 * @package F1Store\Config
 */

/* ------------------------------------------------------------------ */
/*  Database credentials                                               */
/* ------------------------------------------------------------------ */

$host = "localhost";
$user = "root";
$pass = "";
$db   = "ecommerce";

/* ------------------------------------------------------------------ */
/*  Create connection                                                  */
/* ------------------------------------------------------------------ */

$conn = mysqli_connect($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
