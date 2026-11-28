# F1 Merch Store 🏎️

An e-commerce web application for Formula 1 fans to browse and purchase official team merchandise. Built with **PHP**, **MySQL**, and vanilla **CSS**.

## Features

- **User Authentication** — Secure login & registration with bcrypt-hashed passwords, CSRF protection, and session fixation defense
- **Product Catalog** — Browse by brand or category with prepared-statement filtering
- **Product Detail** — View descriptions, select sizes, and read/write reviews
- **Shopping Cart** — Session-based cart with per-size line items and quantity controls
- **Wishlist** — Save favourite products for later
- **Checkout & Orders** — Transactional order placement and full order history on the dashboard

## Project Structure

```
f1-ecomm/
│
├── index.php                 # Homepage
├── products.php              # Product listing with filters
├── product.php               # Single product detail
├── cart.php                  # Shopping cart view
├── wishlist.php              # Wishlist view
├── checkout.php              # Checkout / order summary
├── dashboard.php             # User dashboard (order history)
│
├── auth/                     # Authentication pages
│   ├── login.php
│   ├── register.php
│   └── logout.php
│
├── handlers/                 # POST action handlers (CSRF-protected, no UI)
│   ├── cart_add.php
│   ├── cart_update.php
│   ├── cart_remove.php
│   ├── wishlist_add.php
│   ├── wishlist_remove.php
│   ├── order_place.php
│   └── review_add.php
│
├── config/                   # Configuration & bootstrap
│   ├── bootstrap.php         # Central app initialization (headers, session, config)
│   ├── database.php          # MySQLi connection (env-aware)
│   └── constants.php         # Site-wide constants & allowlists
│
├── helpers/                  # Reusable PHP helper functions
│   ├── auth_helper.php
│   ├── cart_helper.php
│   ├── product_helper.php
│   └── security_helper.php   # CSRF, XSS escaping, security headers, session hardening
│
├── includes/                 # Shared layout partials
│   ├── header.php            # Navigation bar
│   └── footer.php            # Site footer
│
├── assets/
│   ├── css/                  # Stylesheets
│   └── images/               # Image assets
│
├── database/
│   └── schema.sql            # Full DB schema + seed data
│
├── docs/
│   └── HLD.md                # High-Level Design & Security Architecture
│
└── README.md
```

## Architecture & HLD

See [docs/HLD.md](docs/HLD.md) for the full High-Level Design, system architecture diagram, ER diagram, request flows, and security controls.

## Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/Anupam0-0/webtech-project.git
   ```

2. **Set up the database:**
   - Create a MySQL database named `ecommerce`
   - Import the schema: `mysql -u root ecommerce < database/schema.sql`

3. **Configure credentials:**
   - Set `DB_HOST`, `DB_USER`, `DB_PASS`, `DB_NAME` environment variables, or update defaults in `config/database.php`

4. **Deploy to a web server:**
   - Copy the project into your web server's document root (e.g. `xampp/htdocs/ecommerce`)
   - Open `http://localhost/ecommerce` in your browser

## Contributing

Contributions are welcome! Fork the repository and submit a pull request with your enhancements.
