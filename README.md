# F1 Merch Store 🏎️

An e-commerce web application for Formula 1 fans to browse and purchase official team merchandise. Built with **PHP**, **MySQL**, and vanilla **CSS**.

## Features

- **User Authentication** — Secure login & registration with bcrypt-hashed passwords
- **Product Catalog** — Browse by brand or category with server-side filtering
- **Product Detail** — View descriptions, select sizes, and read/write reviews
- **Shopping Cart** — Session-based cart with per-size line items and quantity controls
- **Wishlist** — Save favourite products for later
- **Checkout & Orders** — Place orders and view full order history on the dashboard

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
├── handlers/                 # POST action handlers (no UI)
│   ├── cart_add.php
│   ├── cart_update.php
│   ├── cart_remove.php
│   ├── wishlist_add.php
│   ├── wishlist_remove.php
│   ├── order_place.php
│   └── review_add.php
│
├── config/                   # Configuration files
│   ├── database.php          # Database connection
│   └── constants.php         # Site-wide constants
│
├── helpers/                  # Reusable PHP helper functions
│   ├── auth_helper.php
│   ├── cart_helper.php
│   └── product_helper.php
│
├── includes/                 # Shared layout partials
│   ├── header.php            # Navigation bar
│   └── footer.php            # Site footer
│
├── assets/
│   ├── css/                  # Stylesheets
│   │   ├── home.css
│   │   ├── auth.css
│   │   ├── products.css
│   │   ├── product-detail.css
│   │   ├── cart.css
│   │   ├── checkout.css
│   │   ├── dashboard.css
│   │   └── wishlist.css
│   └── images/               # Image assets
│       ├── collection/
│       └── merch/
│
├── database/
│   └── schema.sql            # Full DB schema + seed data
│
└── README.md
```

## Architecture

| Layer | Responsibility |
|-------|---------------|
| **Pages** (`*.php` at root) | Entry-point scripts that render HTML views |
| **Handlers** (`handlers/`) | Accept POST requests, perform logic, redirect |
| **Helpers** (`helpers/`) | Pure PHP functions shared across pages |
| **Config** (`config/`) | Database credentials and global constants |
| **Includes** (`includes/`) | Reusable HTML partials (header, footer) |
| **Assets** (`assets/`) | Static CSS and image files |

## Installation

1. **Clone the repository:**
   ```bash
   git clone https://github.com/Anupam0-0/webtech-project.git
   ```

2. **Set up the database:**
   - Create a MySQL database named `ecommerce`
   - Import the schema: `mysql -u root ecommerce < database/schema.sql`

3. **Configure credentials:**
   - Edit `config/database.php` with your MySQL host, user, and password

4. **Deploy to a web server:**
   - Copy the project into your web server's document root (e.g. `xampp/htdocs/ecommerce`)
   - Open `http://localhost/ecommerce` in your browser

## Usage

1. **Register / Login** — Create an account or sign in
2. **Browse Products** — Use the homepage grids or the product listing with filters
3. **Add to Cart** — Open a product, select a size, and add it
4. **Manage Wishlist** — Save items for later from the product detail page
5. **Checkout** — Review your cart, enter a shipping address, and place your order
6. **Dashboard** — View your complete order history

## Contributing

Contributions are welcome! Fork the repository and submit a pull request with your enhancements.
