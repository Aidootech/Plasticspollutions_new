-- PlasticPollutions Database Schema
-- Pentecost University Environmental Action Group

CREATE DATABASE IF NOT EXISTS plastics_pollutions_DB
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE plastics_pollutions_DB;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    visitor_id VARCHAR(12) NOT NULL UNIQUE,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    profile_photo VARCHAR(255) NULL,
    password_hash VARCHAR(255) NOT NULL,
    failed_attempts INT DEFAULT 0,
    lockout_until DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_visitor_id (visitor_id)
) ENGINE=InnoDB;

-- Donations table
CREATE TABLE IF NOT EXISTS donations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    amount DECIMAL(10, 2) NOT NULL,
    cause VARCHAR(100) NOT NULL DEFAULT 'General',
    payment_method ENUM('bank', 'momo') NOT NULL DEFAULT 'bank',
    momo_network VARCHAR(50) NULL,
    momo_number VARCHAR(20) NULL,
    message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB;

-- Contact messages table
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    email VARCHAR(255) NOT NULL,
    subject VARCHAR(300) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- News/Blog posts table
CREATE TABLE IF NOT EXISTS news_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(300) NOT NULL,
    content TEXT NOT NULL,
    author VARCHAR(200) DEFAULT 'PlasticPollutions Team',
    image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Petition signatures
CREATE TABLE IF NOT EXISTS petitions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_petition_email (email)
) ENGINE=InnoDB;

-- User pledges
CREATE TABLE IF NOT EXISTS pledges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    pledge_text VARCHAR(300) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_pledge_email (email)
) ENGINE=InnoDB;

-- Site statistics (visitor counter)
CREATE TABLE IF NOT EXISTS site_stats (
    id INT AUTO_INCREMENT PRIMARY KEY,
    stat_key VARCHAR(50) NOT NULL UNIQUE,
    stat_value BIGINT DEFAULT 0
) ENGINE=InnoDB;

-- Insert default stats
INSERT INTO site_stats (stat_key, stat_value) VALUES
    ('visitor_count', 0),
    ('total_donations', 0)
ON DUPLICATE KEY UPDATE stat_key = stat_key;

-- Sample news posts
INSERT INTO news_posts (title, content, author) VALUES
    ('Pentecost University Launches Plastic Cleanup Drive', 'PlasticPollutions organized a campus-wide cleanup removing over 500kg of plastic waste from surrounding waterways.', 'PlasticPollutions Team'),
    ('New Recycling Bins Installed Across Campus', 'In partnership with local authorities, 25 new recycling stations have been placed around Pentecost University.', 'Sarah Mensah'),
    ('Global Plastic Treaty Progress Report', 'The UN plastic pollution treaty negotiations show promising steps toward binding international agreements.', 'Dr. Kwame Asante');
