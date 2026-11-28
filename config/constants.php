<?php
/**
 * Application Constants
 *
 * Central place for site-wide constants such as the site name,
 * base URL, asset paths, currency symbol, and validation allowlists.
 *
 * @package F1Store\Config
 */

/* ------------------------------------------------------------------ */
/*  Site identity                                                      */
/* ------------------------------------------------------------------ */

define('SITE_NAME', 'F1 Store');

/**
 * Base URL used in navigation links.
 * Update this to match your local or production environment.
 */
define('BASE_URL', '/ecommerce');

/* ------------------------------------------------------------------ */
/*  Asset paths (relative to the web root)                             */
/* ------------------------------------------------------------------ */

define('ASSETS_CSS',    'assets/css');
define('ASSETS_IMAGES', 'assets/images');

/* ------------------------------------------------------------------ */
/*  Currency                                                           */
/* ------------------------------------------------------------------ */

define('CURRENCY_SYMBOL', '₹');

/* ------------------------------------------------------------------ */
/*  Validation allowlists                                              */
/* ------------------------------------------------------------------ */

define('ALLOWED_SIZES', ['default', 's', 'm', 'l', 'xl']);
