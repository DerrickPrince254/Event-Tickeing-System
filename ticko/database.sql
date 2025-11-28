-- Create Database
CREATE DATABASE IF NOT EXISTS tickify_db;
USE tickify_db;

-- Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Events Table
CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    date DATETIME NOT NULL,
    venue VARCHAR(255) NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    total_tickets INT DEFAULT 100,
    organizer_id INT,
    image_url VARCHAR(255),
    category VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (organizer_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Tickets Table
CREATE TABLE IF NOT EXISTS tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    ticket_code VARCHAR(50) NOT NULL UNIQUE,
    status ENUM('active', 'used', 'cancelled') DEFAULT 'active',
    seat_label VARCHAR(50),
    purchase_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (event_id) REFERENCES events(id)
);

-- Seed Data for Events
INSERT INTO events (title, description, date, venue, price, image_url, category) VALUES
('Neon Nights Concert', 'Experience the electrifying atmosphere of Neon Nights.', '2023-12-15 20:00:00', 'Grand Arena, Nairobi', 1500.00, 'assets/images/concert.jpg', 'Music'),
('Tech Summit 2023', 'The biggest tech conference in East Africa.', '2023-11-20 09:00:00', 'KICC, Nairobi', 5000.00, 'assets/images/tech.jpg', 'Technology'),
('Art & Soul Exhibition', 'A showcase of contemporary African art.', '2023-12-01 10:00:00', 'National Museum', 500.00, 'assets/images/art.jpg', 'Arts');
