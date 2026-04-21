-- ============================================================
-- PashuBazar Database Schema
-- Run this in phpMyAdmin or MySQL CLI
-- ============================================================

CREATE DATABASE IF NOT EXISTS pashubazar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pashubazar;

-- -----------------------------------------------
-- Table: users
-- Stores all registered users (admin, seller, buyer)
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,          -- Stores hashed password
    role ENUM('admin','seller','buyer') NOT NULL DEFAULT 'buyer',
    is_blocked TINYINT(1) DEFAULT 0,         -- 0 = active, 1 = blocked
    phone VARCHAR(20) DEFAULT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- -----------------------------------------------
-- Table: livestock
-- Stores all animal listings by sellers
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS livestock (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seller_id INT NOT NULL,
    name VARCHAR(150) NOT NULL,              -- e.g. "Black Bull"
    type ENUM('cow','goat','sheep','camel','buffalo','other') NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    weight DECIMAL(8,2) NOT NULL,            -- in KG
    age INT NOT NULL,                        -- in months
    description TEXT DEFAULT NULL,
    image VARCHAR(255) DEFAULT 'default.jpg',
    location VARCHAR(200) NOT NULL,
    status ENUM('pending','approved','sold','rejected') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (seller_id) REFERENCES users(id) ON DELETE CASCADE
);

-- -----------------------------------------------
-- Table: requests
-- Stores buyer purchase requests for livestock
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS requests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    buyer_id INT NOT NULL,
    livestock_id INT NOT NULL,
    message TEXT DEFAULT NULL,               -- Optional message from buyer
    status ENUM('pending','accepted','rejected','completed') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (buyer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (livestock_id) REFERENCES livestock(id) ON DELETE CASCADE
);

-- -----------------------------------------------
-- Default Admin Account
-- Email: admin@pashubazar.com | Password: admin123
-- -----------------------------------------------
INSERT INTO users (name, email, password, role) VALUES
('Admin', 'admin@pashubazar.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- Note: The hashed password above = 'password'
-- After setup, change via Admin panel or re-hash 'admin123'

-- Sample seller
INSERT INTO users (name, email, password, role, phone) VALUES
('Rahim Uddin', 'seller@pashubazar.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'seller', '01711000001');

-- Sample buyer
INSERT INTO users (name, email, password, role, phone) VALUES
('Karim Mia', 'buyer@pashubazar.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'buyer', '01811000002');

-- Sample livestock listings (seller_id = 2)
INSERT INTO livestock (seller_id, name, type, price, weight, age, description, image, location, status) VALUES
(2, 'Black Bull', 'cow', 85000.00, 320.00, 36, 'Strong healthy black bull, fully vaccinated. Good for Qurbani.', 'default.jpg', 'Dhaka, Mirpur', 'approved'),
(2, 'White Goat', 'goat', 12000.00, 25.00, 18, 'Pure white goat, healthy and active.', 'default.jpg', 'Chattogram, Hathazari', 'approved'),
(2, 'Brown Cow', 'cow', 70000.00, 280.00, 30, 'Brown desi cow, good weight, Qurbani ready.', 'default.jpg', 'Sylhet Sadar', 'approved'),
(2, 'Desert Camel', 'camel', 200000.00, 550.00, 60, 'Imported camel, ideal for large Qurbani gatherings.', 'default.jpg', 'Dhaka, Keraniganj', 'approved'),
(2, 'Sheep Pair', 'sheep', 25000.00, 40.00, 24, 'Two healthy sheep sold together.', 'default.jpg', 'Rajshahi Sadar', 'pending');
