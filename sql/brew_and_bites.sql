-- Brew & Bites Coffee - Database Schema and Seed Data
-- Safe header to create/select DB and avoid #1046 errors

CREATE DATABASE IF NOT EXISTS brew_and_bites
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE brew_and_bites;

SET NAMES utf8mb4;
SET time_zone = '+00:00';

-- Drop tables if re-importing (CAUTION: data loss)
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS admins;
DROP TABLE IF EXISTS users;
SET FOREIGN_KEY_CHECKS = 1;

-- USERS
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ADMINS
CREATE TABLE admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- PRODUCTS
CREATE TABLE products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  category ENUM('Coffee','Desserts','Snacks') NOT NULL,
  price DECIMAL(10,2) NOT NULL,
  image VARCHAR(255) DEFAULT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ORDERS
CREATE TABLE orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  status ENUM('Pending','Preparing','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',

  subtotal DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  tax DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  delivery_fee DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  total_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,

  customer_name VARCHAR(120) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  address TEXT NOT NULL,
  pincode VARCHAR(10) NOT NULL,
  notes VARCHAR(255) DEFAULT NULL,
  payment_method VARCHAR(40) NOT NULL DEFAULT 'COD',

  order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

  CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id)
    ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ORDER ITEMS
CREATE TABLE order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  product_id INT NOT NULL,
  quantity INT NOT NULL DEFAULT 1,
  price DECIMAL(10,2) NOT NULL, -- snapshot of product price at time of order
  CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id)
    ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products(id)
    ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- MESSAGES (Contact Form)
CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL,
  subject VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Admin (username: admin, password: Admin@123)
-- Hash generated via PHP password_hash('Admin@123', PASSWORD_DEFAULT)
INSERT INTO `admins` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', '$2y$10$kiTbfNM/qbLIXaZ13kJyQ.VmgmNsd726B4DvlNPg05lQsjkpOVNnK', '2025-08-17 14:08:56');

-- Seed Users (optional demo user) - password: user123
INSERT INTO users (name, email, password) VALUES
('Demo User', 'user@example.com', '$2y$10$0vZ9mP9gqC4wzQqgUo7sWeBf1Kkq6p2b0m8v9JrL4ZV7e0n2U9b8C');

-- Seed Products (sample menu)
INSERT INTO `products` (`id`, `name`, `category`, `price`, `image`, `created_at`) VALUES
(1, 'Signature Latte', 'Coffee', 179.00, '../assets/img/coffee1.jpg', '2025-08-17 16:35:13'),
(2, 'Classic Cappuccino', 'Coffee', 169.00, '../assets/img/cappuccino.jpg', '2025-08-17 14:08:56'),
(3, 'Iced Americano', 'Coffee', 149.00, '../assets/img/iced.jpg', '2025-08-17 14:08:56'),
(4, 'Mocha Delight', 'Coffee', 199.00, '../assets/img/mocha.jpg', '2025-08-17 14:08:56'),
(5, 'Choco Lava Cake', 'Desserts', 149.00, '../assets/img/choco.jpg', '2025-08-17 14:08:56'),
(6, 'New York Cheesecake', 'Desserts', 219.00, '../assets/img/nycheese.jpg', '2025-08-17 14:08:56'),
(7, 'Blueberry Muffin', 'Desserts', 129.00, '../assets/img/berry.jpg', '2025-08-17 14:08:56'),
(8, 'Ice Cream Cake', 'Desserts', 499.00, '../assets/img/icecake.jpg', '2025-08-17 14:08:56'),
(9, 'Grilled Paneer Sandwich', 'Snacks', 199.00, '../assets/img/grilledp.jpg', '2025-08-17 14:08:56'),
(10, 'Veg Club Sandwich', 'Snacks', 189.00, '../assets/img/veg.jpg', '2025-08-17 14:08:56'),
(11, 'Herbed Potato Wedges', 'Snacks', 139.00, '../assets/img/herbed.jpg', '2025-08-17 14:08:56');

-- Optional sample order for quick testing (uncomment if needed)
-- INSERT INTO orders (user_id, status, subtotal, tax, delivery_fee, total_amount, customer_name, phone, address, pincode, notes, payment_method)
-- VALUES (1, 'Pending', 328.00, 16.40, 39.00, 383.40, 'Demo User', '9876543210', '221B Baker Street, Bengaluru', '560001', 'No onions', 'COD');
-- INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
-- (1, 1, 1, 179.00),
-- (1, 7, 1, 129.00);
