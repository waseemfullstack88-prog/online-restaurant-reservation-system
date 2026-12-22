-- Online Restaurant Reservation System
-- Import this file in phpMyAdmin (XAMPP) to create the database

CREATE DATABASE IF NOT EXISTS restaurant_reservation;
USE restaurant_reservation;

-- Users table (customers + admin)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('customer', 'admin') NOT NULL DEFAULT 'customer',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Restaurant tables
CREATE TABLE tables (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_number VARCHAR(20) NOT NULL UNIQUE,
    capacity INT NOT NULL,
    location VARCHAR(100) DEFAULT 'Main Hall',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Reservations
CREATE TABLE reservations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    table_id INT NOT NULL,
    user_id INT NOT NULL,
    guest_name VARCHAR(100) NOT NULL,
    guest_phone VARCHAR(20) NOT NULL,
    party_size INT NOT NULL DEFAULT 1,
    reservation_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    status ENUM('active', 'completed', 'cancelled') NOT NULL DEFAULT 'active',
    created_by_admin TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (table_id) REFERENCES tables(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Default admin account: email admin@restaurant.com / password: admin123
INSERT INTO users (name, email, phone, password, role) VALUES
('Administrator', 'admin@restaurant.com', '03000000000', '$2y$10$yg3rXQHHdLmjDRcTHJbcoeZWQVI7/q46hwRZkRvRWr6FZq.cTaZPe', 'admin');

-- Sample tables
INSERT INTO tables (table_number, capacity, location) VALUES
('T1', 2, 'Main Hall'),
('T2', 2, 'Main Hall'),
('T3', 4, 'Main Hall'),
('T4', 4, 'Main Hall'),
('T5', 6, 'Main Hall'),
('T6', 4, 'Garden'),
('T7', 6, 'Garden'),
('T8', 8, 'Garden'),
('T9', 2, 'Balcony'),
('T10', 4, 'Balcony');
