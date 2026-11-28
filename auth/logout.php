<?php
/**
 * Logout Handler
 *
 * Destroys the current session and redirects to the login page.
 *
 * @package F1Store\Auth
 */

session_start();
session_destroy();

header("Location: login.php");
exit();
