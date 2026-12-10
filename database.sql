CREATE DATABASE IF NOT EXISTS shop2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE shop2;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    price DECIMAL(15, 0) NOT NULL,
    quantity INT NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    total_amount DECIMAL(15, 0) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO products (name, price, quantity) VALUES
('Bàn phím cơ Lingbao K75 3 Mode', 850000, 15),
('Chuột không dây Logitech G304', 790000, 20),
('Tai nghe Gaming HyperX Cloud II', 1890000, 10),
('Giá đỡ Laptop nhôm nguyên khối', 320000, 25);
