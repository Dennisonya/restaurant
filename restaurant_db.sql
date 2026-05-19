CREATE DATABASE IF NOT EXISTS restaurant_db;
USE restaurant_db;

-- 1. Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 2. Categories Table
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE
);

-- 3. Menu Items Table
CREATE TABLE IF NOT EXISTS menu_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE CASCADE
);

-- 4. Reservations Table
CREATE TABLE IF NOT EXISTS reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    num_guests INT NOT NULL,
    reservation_date DATE NOT NULL,
    reservation_time TIME NOT NULL,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- 5. Orders Table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_price DECIMAL(10, 2) NOT NULL,
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Insert Default Admin and Seed Data
INSERT INTO users (username, password, role) VALUES 
('admin', '$2y$10$7rXgZ1aE9gBumT8fVbNfEu9K0vQ1H8jIepgGvC9a.f3mZgXo/mD2C', 'admin'), -- Password: adminpassword
('customer', '$2y$10$7rXgZ1aE9gBumT8fVbNfEu9K0vQ1H8jIepgGvC9a.f3mZgXo/mD2C', 'user');

INSERT INTO categories (name) VALUES ('Starters'), ('Mains'), ('Desserts');

INSERT INTO menu_items (category_id, name, description, price) VALUES 
(1, 'Garlic Bread', 'Toasted bread with garlic butter and herbs', 4.99),
(2, 'Gourmet Burger', 'Juicy beef patty with cheese and fries', 12.99),
(3, 'Chocolate Brownie', 'Served warm with vanilla ice cream', 6.50);