CREATE DATABASE IF NOT EXISTS store_inventory CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE store_inventory;

DROP TABLE IF EXISTS products;

CREATE TABLE products (
    id INT(11) NOT NULL AUTO_INCREMENT,
    product_name VARCHAR(100) NOT NULL,
    category VARCHAR(50) NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    stock_quantity INT(11) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO products (product_name, category, unit_price, stock_quantity) VALUES
('Lucky Me Pancit Canton Original', 'Noodles', 16.00, 120),
('Century Tuna Flakes in Oil 155g', 'Canned Goods', 38.50, 45),
('Kopiko Brown Coffee Twin Pack', 'Beverages', 12.00, 80),
('Silver Swan Soy Sauce 385ml', 'Condiments', 24.00, 8),
('Safeguard Bar Soap 60g', 'Toiletries', 28.00, 30),
('Piattos Cheese 40g', 'Snacks', 18.00, 0);
