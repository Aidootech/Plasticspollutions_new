-- Migration for existing plastic_pollutions database
-- Run this if you already imported the original schema.sql

USE plastics_pollutions_DB;

ALTER TABLE users MODIFY visitor_id VARCHAR(12) NOT NULL;

-- Run only if profile_photo column does not exist yet:
ALTER TABLE users ADD COLUMN profile_photo VARCHAR(255) NULL AFTER email;

-- Petition & pledge tables
CREATE TABLE IF NOT EXISTS petitions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS pledges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    pledge_text VARCHAR(300) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Donation payment fields (run if upgrading):
ALTER TABLE donations ADD COLUMN cause VARCHAR(100) NOT NULL DEFAULT 'General' AFTER amount;
ALTER TABLE donations ADD COLUMN payment_method ENUM('bank', 'momo') NOT NULL DEFAULT 'bank' AFTER cause;
ALTER TABLE donations ADD COLUMN momo_network VARCHAR(50) NULL AFTER payment_method;
ALTER TABLE donations ADD COLUMN momo_number VARCHAR(20) NULL AFTER momo_network;
