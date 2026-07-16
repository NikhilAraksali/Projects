CREATE DATABASE IF NOT EXISTS news_blog;

USE news_blog;

CREATE TABLE IF NOT EXISTS news (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    image VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Default administrator: username admin, password admin123
INSERT INTO users (username, password) VALUES
('admin', '$2y$10$aMDKuhYarFL.pnQZKCsn4u0rPHHldeIxC0ItvotZWl.B5SXPB9S2m')
ON DUPLICATE KEY UPDATE username = username;
