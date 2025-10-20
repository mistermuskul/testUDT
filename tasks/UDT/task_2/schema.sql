CREATE DATABASE IF NOT EXISTS test_udt;
USE test_udt;

CREATE TABLE IF NOT EXISTS product (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    art VARCHAR(255) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY unique_name_art (name, art)
);

INSERT INTO product (name, art, price, quantity) VALUES 
('Кольцо', '12345', 150.00, 1),
('Кольцо', '123456', 200.00, 2)
ON DUPLICATE KEY UPDATE 
price = VALUES(price),
quantity = VALUES(quantity),
updated_at = CURRENT_TIMESTAMP;
