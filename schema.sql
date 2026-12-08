CREATE DATABASE IF NOT EXISTS disasterready CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE disasterready;

-- Users (LGU staff/admin)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('admin','lgu_staff') DEFAULT 'lgu_staff',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Alerts / Advisories
CREATE TABLE alerts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    category ENUM('typhoon','flood','earthquake','tsunami','landslide','general') NOT NULL,
    severity ENUM('info','advisory','warning','critical') DEFAULT 'advisory',
    content TEXT NOT NULL,
    source VARCHAR(150) DEFAULT 'PAGASA',
    barangay VARCHAR(100) DEFAULT NULL,
    posted_by INT,
    posted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_active TINYINT(1) DEFAULT 1,
    FOREIGN KEY (posted_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Evacuation Centers
CREATE TABLE evacuation_centers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    barangay VARCHAR(100) NOT NULL,
    municipality VARCHAR(100) NOT NULL,
    address VARCHAR(255),
    capacity INT DEFAULT 0,
    contact_person VARCHAR(100),
    contact_number VARCHAR(30),
    latitude DECIMAL(10,7),
    longitude DECIMAL(10,7),
    is_active TINYINT(1) DEFAULT 1
);

-- Emergency Hotlines
CREATE TABLE hotlines (
    id INT AUTO_INCREMENT PRIMARY KEY,
    agency VARCHAR(150) NOT NULL,
    category ENUM('police','fire','hospital','disaster','utility','other') NOT NULL,
    phone VARCHAR(50) NOT NULL,
    address VARCHAR(255),
    is_active TINYINT(1) DEFAULT 1
);

-- Incident Reports
CREATE TABLE incident_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    reporter_name VARCHAR(100),
    contact VARCHAR(50),
    barangay VARCHAR(100),
    description TEXT NOT NULL,
    photo_path VARCHAR(255),
    latitude DECIMAL(10,7),
    longitude DECIMAL(10,7),
    status ENUM('pending','reviewed','resolved') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Subscribers
CREATE TABLE subscribers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(150),
    phone VARCHAR(30),
    barangay VARCHAR(100) NOT NULL,
    channel ENUM('email','sms','both') DEFAULT 'email',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Checklists (downloadable)
CREATE TABLE checklists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    slug VARCHAR(150) UNIQUE NOT NULL,
    description TEXT,
    file_path VARCHAR(255),
    downloads INT DEFAULT 0
);

-- News & Updates
CREATE TABLE news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    posted_by INT,
    posted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (posted_by) REFERENCES users(id) ON DELETE SET NULL
);

-- Seed admin user (password: Admin@123)
INSERT INTO users (full_name, email, password_hash, role) VALUES
('System Admin', 'admin@disasterready.ph', '$2y$10$e0NRi8lVfJ1qo6VwLz1rXuJ0Y2pQ6pZ0n8h7y6T5s4R3q2P1o0N9m', 'admin');

-- Sample data
INSERT INTO evacuation_centers (name, barangay, municipality, address, capacity, contact_person, contact_number, latitude, longitude) VALUES
('Tagbilaran City Gymnasium', 'Poblacion I', 'Tagbilaran City', 'Carlos P. Garcia Ave, Tagbilaran', 500, 'Engr. Juan Dela Cruz', '09171234567', 9.6412, 123.8560),
('Bohol Wisdom School', 'Cogon', 'Tagbilaran City', 'Cogon District, Tagbilaran', 300, 'Ms. Maria Santos', '09181234567', 9.6480, 123.8500),
('Baclayon Municipal Hall', 'Poblacion', 'Baclayon', 'Baclayon, Bohol', 250, 'Mr. Pedro Reyes', '09191234567', 9.6230, 123.9160);

INSERT INTO hotlines (agency, category, phone, address) VALUES
('Tagbilaran City Police Station', 'police', '117 / (038) 411-2345', 'Tagbilaran City'),
('Bureau of Fire Protection - Bohol', 'fire', '(038) 411-6789', 'Tagbilaran City'),
('Governor Celestino Gallares Memorial Hospital', 'hospital', '(038) 411-3333', 'Tagbilaran City'),
('Bohol Provincial Disaster Risk Reduction Office', 'disaster', '(038) 411-0000', 'Tagbilaran City'),
('Bohol Electric Cooperative (BOHECO)', 'utility', '(038) 411-2222', 'Tagbilaran City'),
('NDRRMC', 'disaster', '911 / (02) 8911-1406', 'National');

INSERT INTO alerts (title, category, severity, content, source, barangay) VALUES
('Typhoon Signal No. 2 raised over Bohol', 'typhoon', 'warning', 'PAGASA has raised Tropical Cyclone Wind Signal No. 2 over Bohol. Expect winds of 62-88 km/h within 24 hours. Secure loose objects and prepare go-bags.', 'PAGASA', NULL),
('Flood advisory for low-lying barangays', 'flood', 'advisory', 'Moderate to heavy rains may cause flooding in low-lying areas of Tagbilaran, Baclayon, and Dauis. Monitor water levels.', 'MDRRMO', 'Tagbilaran City');