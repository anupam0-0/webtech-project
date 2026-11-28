<?php
/**
 * Authentication Helper Functions
 *
 * Utility functions for checking login state and enforcing
 * authentication on protected pages.
 *
 * @package F1Store\Helpers
 */

/**
 * Redirect unauthenticated users to the login page.
 *
 * Call this at the top of any page that requires a logged-in user.
 *
 * @param  string  $loginPath  Relative or absolute path to the login page.
 * @return void
 */
function requireLogin(string $loginPath = "auth/login.php"): void
{
    if (!isset($_SESSION["user_id"])) {
        header("Location: $loginPath");
        exit();
    }
}

/**
 * Check whether a user is currently logged in.
 *
 * @return bool
 */
function isLoggedIn(): bool
{
    return isset($_SESSION["user_id"]);
}
