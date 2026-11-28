-- ==========================================================
-- F1 Store — Database Schema
--
-- Run this file against a MySQL/MariaDB instance to set up
-- the full database structure.  The seed data at the bottom
-- populates the products and collection tables with sample
-- merchandise.
-- ==========================================================


-- ----------------------------------------------------------
-- 1. Users
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id       INT AUTO_INCREMENT PRIMARY KEY,
    name     VARCHAR(100)  NOT NULL,
    email    VARCHAR(100)  NOT NULL UNIQUE,
    password VARCHAR(255)  NOT NULL
);


-- ----------------------------------------------------------
-- 2. Products
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100)  NOT NULL,
    price       DECIMAL(10,2) NOT NULL,
    image       VARCHAR(255)  NOT NULL,
    description VARCHAR(1000) NOT NULL DEFAULT 'Experience the excitement of Formula 1 with this premium F1 merchandise designed for passionate motorsport fans. Made from high-quality materials, it offers a perfect combination of style, comfort, and durability.',
    category    VARCHAR(100)  NOT NULL,
    brand       VARCHAR(100)  NOT NULL
);


-- ----------------------------------------------------------
-- 3. Collections (homepage carousel)
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS collection (
    id    INT AUTO_INCREMENT PRIMARY KEY,
    name  VARCHAR(100),
    image VARCHAR(100)
);


-- ----------------------------------------------------------
-- 4. Wishlist
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS wishlist (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    product_id INT NOT NULL,
    FOREIGN KEY (user_id)    REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);


-- ----------------------------------------------------------
-- 5. Cart
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS cart (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    product_id INT NOT NULL,
    quantity   INT NOT NULL DEFAULT 1,
    FOREIGN KEY (user_id)    REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);


-- ----------------------------------------------------------
-- 6. Orders
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS orders (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT            NOT NULL,
    address     VARCHAR(255)   NOT NULL,
    total_price DECIMAL(10,2)  NOT NULL,
    order_date  TIMESTAMP      DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);


-- ----------------------------------------------------------
-- 7. Order Items (line items for each order)
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS order_items (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    order_id   INT            NOT NULL,
    product_id INT            NOT NULL,
    size       VARCHAR(10)    NOT NULL DEFAULT 'default',
    quantity   INT            NOT NULL,
    price      DECIMAL(10,2)  NOT NULL,
    FOREIGN KEY (order_id)   REFERENCES orders(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);


-- ----------------------------------------------------------
-- 8. Reviews
-- ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS reviews (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    user_id     INT       NOT NULL,
    product_id  INT       NOT NULL,
    rating      INT       NOT NULL CHECK (rating BETWEEN 1 AND 5),
    review      TEXT      NOT NULL,
    review_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id)    REFERENCES users(id),
    FOREIGN KEY (product_id) REFERENCES products(id)
);


-- ==========================================================
-- Seed Data — Products
-- ==========================================================

INSERT INTO products (name, brand, category, price, image) VALUES
('Ferrari Red T-Shirt',              'ferrari',  'tshirt',  8025.99,  'ferrari_tshirt.png'),
('Mercedes Black T-Shirt',           'mercedes', 'tshirt',  6022.99,  'mercedes_tshirt.png'),
('Red Bull Racing Cap',              'redbull',  'cap',     6018.99,  'redbull_cap.png'),
('Ferrari Sports Jacket',            'ferrari',  'jacket',  6079.99,  'ferrari_jacket.png'),
('Mercedes Grey Cap',                'mercedes', 'cap',     6019.99,  'mercedes_cap.png'),
('Red Bull Blue Jacket',             'redbull',  'jacket',  6089.99,  'redbull_jacket.png'),
('Ferrari Polo T-Shirt',             'ferrari',  'tshirt',  6029.99,  'ferrari_polo.png'),
('Mercedes White Jacket',            'mercedes', 'jacket',  6095.99,  'mercedes_jacket.png'),
('Red Bull Casual T-Shirt',          'redbull',  'tshirt',  6020.99,  'redbull_tshirt.png'),
('Ferrari Limited Edition Cap',      'ferrari',  'cap',     6027.99,  'ferrari_cap.png'),
('Mercedes Performance Jacket',      'mercedes', 'jacket',  60120.99, 'mercedes_hoodie.png'),
('Red Bull Official Racing Jacket',  'redbull',  'jacket',  60129.99, 'redbull_racing_jacket.png'),
('Ferrari Track Jacket',             'ferrari',  'jacket',  60110.99, 'ferrari_track_jacket.png'),
('Mercedes Premium T-Shirt',         'mercedes', 'tshirt',  6035.99,  'mercedes_premium_tshirt.png'),
('Red Bull Driver Cap',              'redbull',  'cap',     6022.99,  'redbull_driver_cap.png'),
('Ferrari Team Hoodie',              'ferrari',  'jacket',  6099.99,  'ferrari_hoodie.jpg'),
('Mercedes Russell Cap',             'mercedes', 'cap',     6024.99,  'mercedes_russell_cap.png'),
('Red Bull Softshell Jacket',        'redbull',  'jacket',  60140.99, 'redbull_softshell_jacket.jpg'),
('Ferrari Leclerc Cap',              'ferrari',  'cap',     6020.99,  'ferrari_leclrec_cap.png'),
('Mercedes Grey T-Shirt',            'mercedes', 'tshirt',  6026.99,  'mercedes_grey_tshirt.png');


-- ==========================================================
-- Seed Data — Collections
-- ==========================================================

INSERT INTO collection (name, image) VALUES
('Drive to Survive Collection', 'drive-to-surive.png'),
('F175',                        'F175.png'),
('Ferrari Teamwear',            'ferrari-teamwear.png'),
('Campus Collection',           'campus-collection.png'),
('Graphic Collection',          'graphic-collection.png'),
('Latest Headwear',             'latest-headwear.png'),
('Mini Helmet Collection',      'mini-helmet.png');
