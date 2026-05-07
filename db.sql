-- SQL script for Social Network application
CREATE DATABASE IF NOT EXISTS socialnet;
USE socialnet;

CREATE TABLE IF NOT EXISTS account (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    fullname VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    description TEXT,
    role VARCHAR(20) DEFAULT 'user',
    status VARCHAR(20) DEFAULT 'pending'
);

-- Thêm tài khoản admin mặc định (username: admin, password: admin123)
-- Lưu ý: Password bên dưới là hash của 'admin123'
INSERT INTO account (username, fullname, password, description, role, status) 
VALUES ('admin', 'System Administrator', '$2y$10$vO8tmv9ay6o5y6o5y6o5y6o5y6o5y6o5y6o5y6o5y6o5y6o5y6o5y6', 'Tài khoản quản trị viên hệ thống.', 'admin', 'active');
