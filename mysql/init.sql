-- Устанавливаем кодировку соединения
SET NAMES utf8mb4;

-- Создаем базу данных с правильной кодировкой
CREATE DATABASE IF NOT EXISTS app_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Создаем пользователя с правами доступа с любого хоста
CREATE USER IF NOT EXISTS 'app_user'@'%' IDENTIFIED BY 'app_password';
GRANT ALL PRIVILEGES ON app_db.* TO 'app_user'@'%';

-- Альтернативно: даем доступ root с любого хоста (для разработки)
ALTER USER 'root'@'%' IDENTIFIED BY 'root_password';
GRANT ALL PRIVILEGES ON *.* TO 'root'@'%' WITH GRANT OPTION;

-- Применяем изменения
FLUSH PRIVILEGES;

-- Используем базу данных
USE app_db;

-- Устанавливаем кодировку для сессии
SET NAMES utf8mb4;

-- Создаем тестовую таблицу с правильной кодировкой
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Вставляем тестовые данные
INSERT IGNORE INTO users (name, email) VALUES 
('Иван Иванов', 'ivan@example.com'),
('Петр Петров', 'petr@example.com');
