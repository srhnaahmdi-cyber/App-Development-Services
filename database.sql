-- ================================================================================
-- PROJECT: Internet Application Development Services
-- ACADEMIC YEAR: 2026
-- GROUP PROJECT - IT Students
--
-- TEAM MEMBERS:
-- - Raghad Al-Arifi
-- - Mieaad Al-Hatami
-- - Banan Al-Hatami
-- - Arjuana Bajouda
-- - Afnan Al-Sulami
--
-- DESCRIPTION: Database Schema
-- This SQL file creates all necessary tables for the web application.
-- It has been designed and implemented by the team to store user information,
-- services, orders, and contact messages with proper indexes and constraints.
-- ================================================================================

CREATE DATABASE IF NOT EXISTS app_dev_services;
USE app_dev_services;

-- Users table to store customer information
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(15),
    company VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Services table to store all available services
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    price INT NOT NULL,
    duration VARCHAR(50),
    features TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_name (name),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Orders table to track customer orders
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    service_id INT NOT NULL,
    status ENUM('pending', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    due_date DATE,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE RESTRICT,
    INDEX idx_user_id (user_id),
    INDEX idx_service_id (service_id),
    INDEX idx_status (status),
    INDEX idx_order_date (order_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Contact messages table to store inquiries from the contact form
CREATE TABLE IF NOT EXISTS contact_messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    subject VARCHAR(150) NOT NULL,
    message TEXT NOT NULL,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    read_status BOOLEAN DEFAULT FALSE,
    INDEX idx_email (email),
    INDEX idx_sent_at (sent_at),
    INDEX idx_read_status (read_status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert sample services into the database
INSERT INTO services (name, description, price, duration, features) VALUES
(
    'UI/UX Design',
    'Professional user interface and user experience design services. We create beautiful, intuitive designs that engage your users and improve conversion rates.',
    150000,
    '2-3 weeks',
    'Wireframing, Prototyping, User Research, Visual Design, Usability Testing'
),
(
    'Web Development',
    'Full-stack web application development using modern technologies. From frontend to backend, we build scalable and maintainable web applications.',
    300000,
    '4-8 weeks',
    'Frontend Development, Backend Development, Database Design, API Integration, Deployment'
),
(
    'Database Design',
    'Expert database architecture and design services. We optimize your data structure for performance, security, and scalability.',
    120000,
    '1-2 weeks',
    'Schema Design, Query Optimization, Backup Strategy, Security Implementation'
),
(
    'SEO Optimization',
    'Search engine optimization to increase your online visibility. We implement best practices to rank higher in search results.',
    80000,
    '1 month',
    'Keyword Research, On-page SEO, Technical SEO, Content Optimization, Analytics Setup'
),
(
    'Maintenance & Support',
    'Ongoing maintenance and technical support for your applications. We ensure your systems run smoothly 24/7.',
    50000,
    'Monthly',
    'Bug Fixes, Performance Monitoring, Security Updates, Technical Support'
),
(
    'Digital Marketing',
    'Comprehensive digital marketing strategies to grow your business online. Social media, content marketing, and paid advertising.',
    180000,
    '3 months',
    'Social Media Management, Content Creation, PPC Campaigns, Email Marketing, Analytics'
);
