CREATE DATABASE IF NOT EXISTS lab8_gallery
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE lab8_gallery;

-- 1. Таблица пользователей (для 9.3.1 + 9.3.2 Доп. задание с ролями и сбросом пароля)
CREATE TABLE IF NOT EXISTS users (
                                     id INT AUTO_INCREMENT PRIMARY KEY,
                                     name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    reset_token VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB;

-- 2. Таблица изображений (с просмотрами, SEO-полями title/alt и связью с пользователем)
CREATE TABLE IF NOT EXISTS images (
                                      id INT AUTO_INCREMENT PRIMARY KEY,
                                      user_id INT NOT NULL,
                                      filename VARCHAR(255) NOT NULL,
    orig_path VARCHAR(255) NOT NULL,
    thumb_path VARCHAR(255) NOT NULL,
    title VARCHAR(255) NOT NULL DEFAULT '',
    alt VARCHAR(255) NOT NULL DEFAULT '',
    views INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;

-- 3. Таблица комментариев к фотографиям (9.3.2 Усложненное №3)
CREATE TABLE IF NOT EXISTS comments (
                                        id INT AUTO_INCREMENT PRIMARY KEY,
                                        image_id INT NOT NULL,
                                        author_name VARCHAR(100) NOT NULL,
    body TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (image_id) REFERENCES images(id) ON DELETE CASCADE
    ) ENGINE=InnoDB;