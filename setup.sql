-- BabyCare database setup script
CREATE DATABASE IF NOT EXISTS babycare CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE babycare;

CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(120) NOT NULL,
    image VARCHAR(255) DEFAULT 'https://via.placeholder.com/400x300?text=Baby+Product'
);

CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    address TEXT NOT NULL,
    items_json TEXT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    created_at DATETIME NOT NULL
);

INSERT INTO products (name, description, price, category, image) VALUES
('Organic Baby Lotion', 'Moisturizing lotion for newborn skin with natural ingredients.', 12.99, 'Skin Care', 'images/lotion.jpg'),
('Soft Baby Diapers', 'Gentle and absorbent diapers designed for comfortable sleep.', 18.50, 'Diapers', 'images/wipes.jpg'),
('Baby Bottles Set', 'Easy-feed bottles with anti-colic nipples for feeding time.', 24.99, 'Feeding', 'images/toys.jpg'),
('Nursery Blanket', 'Cozy blanket for babies with breathable soft fabric.', 19.99, 'Nursery', 'images/towel.jpg'),
('Baby Shampoo', 'Tear-free shampoo that cleans gently and protects scalp.', 8.75, 'Bath', 'images/shampoo.jpg');
INSERT INTO products (name, description, price, category, image) VALUES
('Baby Comfort Shoes', 'Soft non-slip shoes for infants, breathable and flexible.', 14.99, 'Footwear', 'images/shoes.jpg');
