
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

CREATE TABLE IF NOT EXISTS medicines (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    medicine_name VARCHAR(100) NOT NULL,
    time TIME NOT NULL,
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- -- Optional: Create an INDEX for better query performance
-- CREATE INDEX idx_user_medicines ON medicines(user_id);
-- CREATE INDEX idx_medicine_time ON medicines(time);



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


