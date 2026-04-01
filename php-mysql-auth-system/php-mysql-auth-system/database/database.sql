CREATE DATABASE IF NOT EXISTS user_auth_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE user_auth_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Mật khẩu mẫu bên dưới đã được hash bằng password_hash('123456', PASSWORD_DEFAULT)
INSERT INTO users (username, password)
VALUES ('admin', '$2y$12$h/OpCo5kDtxLbxwuKEZuRe9Xjjt0O2yeYcEXripN70DSEg4Yb4ixW')
ON DUPLICATE KEY UPDATE username = VALUES(username);
