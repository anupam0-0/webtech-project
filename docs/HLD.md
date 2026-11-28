# F1 Merch Store — High-Level Design (HLD)

## 1. System Overview

**F1 Merch Store** is a server-rendered PHP/MySQL e-commerce web application for browsing, wishlisting, reviewing, and purchasing Formula 1 team merchandise.

### Core Capabilities
- **Authentication:** User registration, login, and logout with bcrypt password hashing and hardened PHP sessions.
- **Catalog & Discovery:** Homepage brand collections, category/brand filtering, and product detail views.
- **Shopping Cart & Wishlist:** Session-backed cart (keyed by `productId_size`) and wishlist.
- **Reviews:** Authenticated users can rate (1–5) and review products.
- **Checkout & Order History:** Transactional order placement (`orders` + `order_items`) and per-user order history dashboard.

---

## 2. System Architecture

The application follows a **layered server-rendered MVC-lite architecture** with a single bootstrap entry point (`config/bootstrap.php`):

```mermaid
flowchart TB
    Browser["Web Browser (HTML / CSS)"]

    subgraph App["PHP Application Layer"]
        Bootstrap["config/bootstrap.php<br/>(Headers, Secure Session, Config, Helpers)"]
        Pages["Presentation / Pages<br/>index.php, products.php, product.php,<br/>cart.php, wishlist.php, checkout.php, dashboard.php"]
        Auth["Authentication<br/>auth/login.php, register.php, logout.php"]
        Handlers["POST Action Handlers<br/>handlers/cart_*.php, wishlist_*.php,<br/>order_place.php, review_add.php"]
        Helpers["Domain & Security Helpers<br/>security_helper.php, auth_helper.php,<br/>cart_helper.php, product_helper.php"]
        Includes["Layout Partials<br/>includes/header.php, footer.php"]
    end

    DB[("MySQL / MariaDB<br/>ecommerce")]
    Session[("PHP Session Store<br/>Cart, Wishlist, CSRF, Auth")]

    Browser -->|"HTTP GET / POST"| Pages
    Browser -->|"HTTP GET / POST"| Auth
    Browser -->|"HTTP POST + CSRF Token"| Handlers

    Pages --> Bootstrap
    Auth --> Bootstrap
    Handlers --> Bootstrap

    Pages --> Includes
    Pages --> Helpers
    Handlers --> Helpers

    Helpers -->|"Prepared Statements (MySQLi)"| DB
    Handlers -->|"Transactions (MySQLi)"| DB
    Bootstrap --> Session
```

### Layer Responsibilities

| Layer | Directory / Files | Responsibility |
|-------|-------------------|----------------|
| **Bootstrap & Config** | `config/bootstrap.php`, `constants.php`, `database.php` | Loads environment-aware DB credentials, constants, HTTP security headers, and hardened session configuration. |
| **Pages (Views)** | `*.php` at root | Handle `GET` requests, fetch read-only data via helpers, and render escaped HTML templates. |
| **Auth** | `auth/*.php` | Registration, login (with session regeneration), and CSRF-protected POST logout. |
| **Handlers (Controllers)** | `handlers/*.php` | Accept `POST` requests only, verify CSRF tokens, validate inputs, mutate state/DB, and redirect (PRG pattern). |
| **Helpers (Services/DAL)** | `helpers/*.php` | Encapsulate all SQL queries (using prepared statements), cart calculations, and security/auth utilities. |
| **Partials** | `includes/header.php`, `footer.php` | Shared navigation bar and footer across all pages. |
| **Assets** | `assets/css/*`, `assets/images/*` | Static per-page stylesheets and product/brand imagery. |

---

## 3. Database Design (ER Diagram)

```mermaid
erDiagram
    USERS ||--o{ ORDERS : places
    USERS ||--o{ REVIEWS : writes
    USERS ||--o{ WISHLIST : saves
    USERS ||--o{ CART : holds
    PRODUCTS ||--o{ ORDER_ITEMS : "ordered in"
    PRODUCTS ||--o{ REVIEWS : receives
    PRODUCTS ||--o{ WISHLIST : "saved in"
    PRODUCTS ||--o{ CART : "added to"
    ORDERS ||--|{ ORDER_ITEMS : contains

    USERS {
        int id PK
        varchar name
        varchar email UK
        varchar password
    }

    PRODUCTS {
        int id PK
        varchar name
        decimal price
        varchar image
        varchar description
        varchar category
        varchar brand
    }

    COLLECTION {
        int id PK
        varchar name
        varchar image
    }

    ORDERS {
        int id PK
        int user_id FK
        varchar address
        decimal total_price
        timestamp order_date
    }

    ORDER_ITEMS {
        int id PK
        int order_id FK
        int product_id FK
        varchar size
        int quantity
        decimal price
    }

    REVIEWS {
        int id PK
        int user_id FK
        int product_id FK
        int rating
        text review
        timestamp review_date
    }
```

---

## 4. Key Request Flows

### 4.1 Authentication & Session Lifecycle
1. `config/bootstrap.php` configures `session.use_strict_mode = 1`, `httponly = true`, `samesite = Lax`, and `secure` (when on HTTPS).
2. On `POST auth/login.php`, the CSRF token is verified, the user is queried by email via a prepared statement, and `password_verify()` validates the bcrypt hash.
3. On success, `session_regenerate_id(true)` issues a fresh session ID (preventing session fixation) and sets `$_SESSION['user_id']`.
4. `POST auth/logout.php` verifies the CSRF token, clears `$_SESSION`, expires the session cookie, and calls `session_destroy()`.

### 4.2 Transactional Checkout Flow
1. `checkout.php` enforces `requireLogin()` and renders the cart summary from `getCartProducts($conn)`.
2. Submitting the form sends a `POST` with `csrf_token` and `address` to `handlers/order_place.php`.
3. `handlers/order_place.php`:
   - Re-verifies authentication and CSRF token.
   - Re-fetches authoritative product prices from MySQL (never trusting client-submitted prices).
   - Opens a MySQL transaction (`begin_transaction()`).
   - Inserts the parent `orders` row and each `order_items` row via prepared statements.
   - Commits the transaction (`commit()`) — or rolls back (`rollback()`) on any failure — then clears `$_SESSION['cart']` and redirects to `dashboard.php?order_success=1`.

---

## 5. Security Controls

| Threat | Mitigation Implemented |
|--------|------------------------|
| **SQL Injection (SQLi)** | All database queries across pages, auth, helpers, and handlers use MySQLi prepared statements (`prepare()` / `bind_param()`). |
| **Cross-Site Request Forgery (CSRF)** | 256-bit per-session tokens (`generateCsrfToken()`, `csrfField()`, `verifyCsrfToken()` with `hash_equals()`) enforced on all `POST` forms including login, register, logout, cart, wishlist, checkout, and reviews. |
| **Cross-Site Scripting (XSS)** | All dynamic output in HTML templates is escaped via `e()` (`htmlspecialchars(..., ENT_QUOTES \| ENT_SUBSTITUTE, 'UTF-8')`). |
| **Session Hijacking / Fixation** | `HttpOnly` + `SameSite=Lax` + strict mode cookies, `session_regenerate_id(true)` on login, and full cookie/session teardown on logout. |
| **Password Exposure** | Passwords hashed with `password_hash(..., PASSWORD_DEFAULT)` (bcrypt) and verified with `password_verify()`. |
| **User Enumeration** | Login returns a generic `"Invalid email or password."` error regardless of whether the email exists. |
| **Information Disclosure** | DB/SQL errors are logged internally via `error_log()` and never printed to users. |
| **Clickjacking & MIME Sniffing** | HTTP headers sent on every response: `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`, `Referrer-Policy`, `Permissions-Policy`. |
| **Tampering / Invalid Input** | Product sizes validated against `ALLOWED_SIZES`, product IDs validated against DB existence, ratings bounded `1..5`, and prices always resolved server-side. |

---

## 6. Production Recommendations (Next Steps)

1. **HTTPS Termination:** Deploy behind Nginx/Apache/Cloudflare with TLS enabled so `session.cookie_secure` activates automatically.
2. **Environment Variables:** Inject `DB_HOST`, `DB_USER`, `DB_PASS`, and `DB_NAME` via server environment / `.env` rather than relying on local defaults.
3. **Database-Backed Cart & Wishlist:** Migrate cart and wishlist storage from `$_SESSION` to the `cart` and `wishlist` tables in `database/schema.sql` for cross-device persistence.
4. **Rate Limiting:** Add IP/account-based throttling on `auth/login.php` and `auth/register.php` to mitigate brute-force attempts.
