DROP DATABASE IF EXISTS php_homework;
CREATE DATABASE php_homework
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE php_homework;

CREATE TABLE users (
    id            INT AUTO_INCREMENT NOT NULL PRIMARY KEY,
    username      VARCHAR(50) NOT NULL,
    email         VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at    DATETIME NOT NULL
) ENGINE = InnoDB;

CREATE TABLE products (
    id           INT AUTO_INCREMENT NOT NULL PRIMARY KEY,
    user_id      INT NOT NULL,
    title        VARCHAR(255) NOT NULL,
    description  TEXT NOT NULL,
    price        DECIMAL(10, 2) NOT NULL,
    image        VARCHAR(255) NULL,
    is_published TINYINT(1) NOT NULL DEFAULT 0,
    created_at   DATETIME NOT NULL,
    updated_at   DATETIME NULL,
    CONSTRAINT fk_products_user FOREIGN KEY (user_id)
        REFERENCES users (id) ON DELETE CASCADE
) ENGINE = InnoDB;
