-- Run this in phpMyAdmin's SQL tab (create/select database `oaken_rental` first)

CREATE DATABASE IF NOT EXISTS oaken_rental;
USE oaken_rental;

CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin','customer') DEFAULT 'customer',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS furniture (
  id INT AUTO_INCREMENT PRIMARY KEY,
  code VARCHAR(50) NOT NULL UNIQUE,      -- short key used in JS, e.g. 'camden'
  sku VARCHAR(50) NOT NULL,               -- display code, e.g. 'SOFA · SOL-014'
  name VARCHAR(150) NOT NULL,
  category VARCHAR(50) NOT NULL,          -- Seating / Tables / Bedroom / Storage
  description TEXT,
  price DECIMAL(10,2) NOT NULL,           -- base monthly price (6-month term)
  image VARCHAR(500),
  tag VARCHAR(50) DEFAULT NULL,           -- e.g. 'Bestseller', 'New', 'Popular'
  stock INT DEFAULT 5,
  status ENUM('available','unavailable') DEFAULT 'available'
);

CREATE TABLE IF NOT EXISTS rentals (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  furniture_id INT NOT NULL,
  months INT NOT NULL,                    -- 3, 6, or 12
  monthly_price DECIMAL(10,2) NOT NULL,   -- price actually charged per month
  status ENUM('pending','active','returned','cancelled') DEFAULT 'pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (furniture_id) REFERENCES furniture(id)
);

CREATE TABLE IF NOT EXISTS newsletter_subscribers (
  id INT AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(150) NOT NULL UNIQUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Seed data matching the original design
INSERT INTO furniture (code, sku, name, category, description, price, image, tag) VALUES
('camden', 'SOFA · SOL-014', 'The Camden Sofa', 'Seating', 'A deep, low-slung three-seat silhouette in rust boucle with a kiln-dried oak frame. Delivered assembled, ready to sit on the same day.', 89.00, 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=800&q=80', 'Bestseller'),
('alder', 'TABLE · DIN-022', 'Alder Dining Table', 'Tables', 'Solid oak dining table with a live-edge detail, comfortably seating six.', 64.00, 'https://images.unsplash.com/photo-1541558869434-2840d308329a?auto=format&fit=crop&w=800&q=80', 'New'),
('wren', 'DESK · OFC-009', 'Wren Writing Desk', 'Tables', 'A slim walnut-veneer desk with a hidden cable channel.', 41.00, 'https://images.unsplash.com/photo-1567016432779-094069958ea5?auto=format&fit=crop&w=800&q=80', NULL),
('haven', 'BED · BED-031', 'Haven Platform Bed', 'Bedroom', 'Queen-size platform frame with an upholstered headboard.', 56.00, 'https://images.unsplash.com/photo-1519947486511-46149fa0a254?auto=format&fit=crop&w=800&q=80', NULL),
('milo', 'CHAIR · LNG-004', 'Milo Lounge Chair', 'Seating', 'A bouclé-shelled swivel chair on a solid walnut base.', 38.00, 'https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?auto=format&fit=crop&w=800&q=80', 'Popular'),
('birch', 'STORAGE · SHF-018', 'Birch Modular Shelf', 'Storage', 'A stackable modular shelving system that grows as your space changes.', 29.00, 'https://images.unsplash.com/photo-1586105251261-72a756497a11?auto=format&fit=crop&w=800&q=80', NULL);
