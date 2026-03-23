-- ============================================
-- Sahasra Chit Funds - Database Schema
-- ============================================

CREATE DATABASE IF NOT EXISTS sahasra_chitfund;
USE sahasra_chitfund;

-- Admin users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Members table
CREATE TABLE IF NOT EXISTS members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    phone VARCHAR(15) NOT NULL,
    address TEXT,
    joined_date DATE DEFAULT (CURRENT_DATE),
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Chit groups table
CREATE TABLE IF NOT EXISTS chit_groups (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    duration INT NOT NULL COMMENT 'in months',
    monthly_contribution DECIMAL(12,2) NOT NULL,
    start_date DATE,
    status ENUM('active','completed','pending') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Group members (many-to-many)
CREATE TABLE IF NOT EXISTS group_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    group_id INT NOT NULL,
    member_id INT NOT NULL,
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (group_id) REFERENCES chit_groups(id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    UNIQUE KEY unique_group_member (group_id, member_id)
);

-- Payments table
CREATE TABLE IF NOT EXISTS payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    group_id INT NOT NULL,
    month INT NOT NULL COMMENT '1 to duration',
    year INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    status ENUM('paid','pending') DEFAULT 'pending',
    paid_date DATE,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE,
    FOREIGN KEY (group_id) REFERENCES chit_groups(id) ON DELETE CASCADE
);

-- Winners / Auction table
CREATE TABLE IF NOT EXISTS winners (
    id INT AUTO_INCREMENT PRIMARY KEY,
    group_id INT NOT NULL,
    member_id INT NOT NULL,
    month INT NOT NULL,
    year INT NOT NULL,
    bid_amount DECIMAL(12,2) NOT NULL,
    discount DECIMAL(12,2) DEFAULT 0,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (group_id) REFERENCES chit_groups(id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(id) ON DELETE CASCADE
);

-- Contact form submissions
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    phone VARCHAR(15),
    email VARCHAR(150),
    message TEXT NOT NULL,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ============================================
-- Default admin user (password: Admin@123)
-- ============================================
INSERT INTO users (name, email, password) VALUES
('Admin', 'admin@sahasrachit.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample chit plans
INSERT INTO chit_groups (name, amount, duration, monthly_contribution, start_date, status) VALUES
('Silver Plan', 100000.00, 10, 10000.00, '2025-01-01', 'active'),
('Gold Plan', 500000.00, 20, 25000.00, '2025-01-01', 'active'),
('Platinum Plan', 1000000.00, 40, 25000.00, '2025-02-01', 'pending');

-- Sample members
INSERT INTO members (name, phone, address) VALUES
('Ravi Kumar', '9876543210', 'Guntur, Andhra Pradesh'),
('Lakshmi Devi', '9876543211', 'Vijayawada, Andhra Pradesh'),
('Suresh Babu', '9876543212', 'Tenali, Andhra Pradesh'),
('Anitha Rani', '9876543213', 'Bapatla, Andhra Pradesh'),
('Venkat Rao', '9876543214', 'Narasaraopet, Andhra Pradesh');
