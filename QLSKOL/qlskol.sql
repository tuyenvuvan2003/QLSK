CREATE DATABASE IF NOT EXISTS qlskol CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE qlskol;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    category VARCHAR(100) NOT NULL,
    event_date DATETIME NOT NULL,
    location VARCHAR(255) NOT NULL,
    banner_image VARCHAR(255) DEFAULT 'default_banner.jpg',
    capacity INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS registrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    status ENUM('pending', 'success', 'checked_in', 'cancelled') DEFAULT 'success',
    qr_code_data VARCHAR(255) UNIQUE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE
);

-- Insert an admin user: password is 'admin123'
INSERT INTO users (full_name, email, password, role) VALUES 
('Administrator', 'admin@qlskol.com', '$2y$10$eE.l1J.x.w.uM5S4q9wXLuZ/z9oA2fLq9O5.s9W.T2Y3Y3Z3A3M3.', 'admin')
ON DUPLICATE KEY UPDATE id=id;
