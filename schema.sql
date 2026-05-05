-- ==========================================
-- MEDICINE REMINDER - DATABASE SCHEMA
-- ==========================================
-- This file contains SQL queries to set up
-- the database and tables for the application

-- 1. CREATE DATABASE
CREATE DATABASE IF NOT EXISTS medicine_tracker;
USE medicine_tracker;

-- 2. CREATE USERS TABLE
-- Stores user account information
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. CREATE MEDICINES TABLE
-- Stores medicine schedules for each user
CREATE TABLE IF NOT EXISTS medicines (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    medicine_name VARCHAR(100) NOT NULL,
    time TIME NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Optional: Create an INDEX for better query performance
CREATE INDEX idx_user_medicines ON medicines(user_id);
CREATE INDEX idx_medicine_time ON medicines(time);

-- ==========================================
-- SAMPLE DATA (Optional - for testing)
-- Uncomment to insert test data after tables are created
-- ==========================================

-- INSERT INTO users (name, email, password) 
-- VALUES (
--     'John Doe', 
--     'john@example.com', 
--     '$2y$10$example_hash_here'
-- );

-- INSERT INTO medicines (user_id, medicine_name, time, notes)
-- VALUES (
--     1,
--     'Aspirin',
--     '08:00',
--     'Take with water'
-- );

-- ==========================================
-- NOTES:
-- ==========================================
-- 1. Password is stored using PHP password_hash()
-- 2. ON DELETE CASCADE means medicines are deleted when user is deleted
-- 3. Timestamps are automatically set to current time
-- 4. Time format is HH:MM (24-hour format)
