SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS shop_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop_db;

DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS categories;

CREATE TABLE categories (
    id   INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    price       DECIMAL(12,0) NOT NULL DEFAULT 0,
    quantity    INT NOT NULL DEFAULT 0,
    category_id INT NOT NULL,
    FOREIGN KEY (category_id) REFERENCES categories(id)
) ENGINE=InnoDB;

INSERT INTO categories (name) VALUES ('Quần áo'), ('Điện tử');

INSERT INTO products (name, price, quantity, category_id) VALUES
('Áo thun nam', 150000, 30, 1),
('Quần jean', 350000, 20, 1),
('Tai nghe Bluetooth', 490000, 15, 2),
('Sạc dự phòng', 290000, 25, 2);
