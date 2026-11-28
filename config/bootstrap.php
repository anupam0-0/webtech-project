<?php
/**
 * Application Bootstrap
 *
 * Single entry point included by all pages, auth scripts, and handlers.
 * Loads configuration, database connection, security & auth helpers,
 * sends HTTP security headers, and initializes the hardened session.
 *
 * @package F1Store\Config
 */

require_once __DIR__ . '/constants.php';
require_once __DIR__ . '/database.php';
require_once __DIR__ . '/../helpers/security_helper.php';
require_once __DIR__ . '/../helpers/auth_helper.php';

sendSecurityHeaders();
startSecureSession();
