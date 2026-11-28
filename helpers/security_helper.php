<?php
/**
 * Security Helper Functions
 *
 * Provides output escaping (XSS prevention), CSRF token generation and
 * verification, hardened session initialization, HTTP security headers,
 * and input allowlist checks.
 *
 * @package F1Store\Helpers
 */

/**
 * Escape a string for safe HTML output (prevents XSS).
 *
 * @param  mixed   $value  Raw value to escape.
 * @return string  HTML-encoded string.
 */
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Send baseline HTTP security headers if headers have not been sent yet.
 *
 * @return void
 */
function sendSecurityHeaders(): void
{
    if (headers_sent()) {
        return;
    }

    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header("Permissions-Policy: geolocation=(), microphone=(), camera=()");
}

/**
 * Start a PHP session with hardened cookie and strict-mode settings.
 *
 * @return void
 */
function startSecureSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);

    session_start();
}

/**
 * Retrieve or generate the per-session CSRF token.
 *
 * @return string  Hex-encoded 256-bit CSRF token.
 */
function generateCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

/**
 * Render a hidden HTML input containing the CSRF token.
 *
 * @return string  HTML `<input type="hidden">` element.
 */
function csrfField(): string
{
    $token = e(generateCsrfToken());
    return '<input type="hidden" name="csrf_token" value="' . $token . '">';
}

/**
 * Verify the submitted CSRF token on state-changing POST requests.
 * Terminates execution with HTTP 403 if the token is missing or invalid.
 *
 * @return void
 */
function verifyCsrfToken(): void
{
    $sessionToken = $_SESSION['csrf_token'] ?? '';
    $postedToken  = $_POST['csrf_token'] ?? '';

    if ($sessionToken === '' || !is_string($postedToken) || !hash_equals($sessionToken, $postedToken)) {
        http_response_code(403);
        die('Invalid or missing CSRF token. Please refresh the page and try again.');
    }
}

/**
 * Validate a product size against the configured allowlist.
 *
 * @param  string  $size  Submitted size string.
 * @return bool
 */
function isValidSize(string $size): bool
{
    return in_array($size, ALLOWED_SIZES, true);
}
