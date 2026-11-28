<?php
/**
 * Header Partial — Navigation Bar
 *
 * Renders the site-wide navigation bar with the F1 logo,
 * wishlist icon, cart icon, and user account icon.
 *
 * This partial is included at the top of every public-facing page
 * via `include "includes/header.php"`.
 *
 * @package F1Store\Includes
 */
?>
<nav class="main-nav">
    <div class="nav-inner">
        <!-- Logo -->
        <div class="nav-logo">
            <a href="index.php">
                <img src="assets/images/f1logo.svg"
                     alt="<?php echo SITE_NAME; ?> Logo"
                     class="nav-logo-img">
            </a>
        </div>

        <!-- Icon links: Wishlist · Cart · Account -->
        <div class="nav-icons">
            <!-- Wishlist -->
            <a href="wishlist.php" class="nav-icon-link" aria-label="Wishlist">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>
                </svg>
            </a>

            <!-- Cart -->
            <a href="cart.php" class="nav-icon-link" aria-label="Shopping Cart">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/>
                    <path d="M3 6h18"/>
                    <path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
            </a>

            <!-- Account / Dashboard -->
            <a href="dashboard.php" class="nav-icon-link" aria-label="My Account">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor"
                     stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <circle cx="12" cy="10" r="3"/>
                    <path d="M7 20.662V19a2 2 0 0 1 2-2h6a2 2 0 0 1 2 2v1.662"/>
                </svg>
            </a>
        </div>
    </div>
</nav>
