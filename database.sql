CREATE DATABASE IF NOT EXISTS online_store CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE online_store;

CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer','admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(180) NOT NULL,
    description TEXT,
    category VARCHAR(100) NOT NULL DEFAULT 'General',
    price DECIMAL(10,2) NOT NULL,
    stock INT UNSIGNED NOT NULL DEFAULT 0,
    image_url VARCHAR(500) DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    delivery_address TEXT NOT NULL,
    phone VARCHAR(40) NOT NULL,
    payment_method VARCHAR(50) NOT NULL,
    status ENUM('Pending','Processing','Shipped','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

CREATE TABLE order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NULL,
    product_name VARCHAR(180) NOT NULL,
    quantity INT UNSIGNED NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    CONSTRAINT fk_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_items_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE SET NULL
) ENGINE=InnoDB;

INSERT INTO products (name, description, category, price, stock, image_url) VALUES
('Wireless Headphones', 'Comfortable wireless headphones with clear sound and a long-lasting battery.', 'Electronics', 499.99, 15, 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=900'),
('Everyday Backpack', 'A practical backpack with room for your laptop, books and daily essentials.', 'Accessories', 349.00, 20, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=900'),
('Classic Wristwatch', 'A clean, timeless watch design for everyday wear.', 'Accessories', 599.00, 8, 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=900'),
('Desk Lamp', 'A modern desk lamp to brighten your study or workspace.', 'Home', 229.50, 12, 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?w=900'),
('Running Shoes', 'Lightweight everyday trainers designed for comfort.', 'Fashion', 799.00, 10, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=900'),
('Ceramic Coffee Mug', 'A simple ceramic mug for your favourite hot drink.', 'Home', 89.99, 30, 'https://images.unsplash.com/photo-1514228742587-6b1558fcca3d?w=900');
