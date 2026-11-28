<?php
/**
 * Logout Handler
 *
 * Enforces POST + CSRF verification, clears session data,
 * invalidates the session cookie, and destroys the session.
 *
 * @package F1Store\Auth
 */

require_once '../config/bootstrap.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit();
}

verifyCsrfToken();

/* Clear all session variables */
$_SESSION = [];

/* Expire the session cookie */
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

session_destroy();

header('Location: login.php');
exit();
