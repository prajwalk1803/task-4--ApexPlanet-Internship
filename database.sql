CREATE DATABASE IF NOT EXISTS foodiehub_db;
USE foodiehub_db;

CREATE TABLE IF NOT EXISTS users(
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(100) NOT NULL,
 email VARCHAR(150) NOT NULL UNIQUE,
 password VARCHAR(255) NOT NULL,
 role ENUM('user','admin') DEFAULT 'user',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS menu_items(
 id INT AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 description TEXT,
 category VARCHAR(100),
 price DECIMAL(10,2) NOT NULL,
 available INT DEFAULT 1,
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX(category),
 INDEX(price)
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders(
 id INT AUTO_INCREMENT PRIMARY KEY,
 user_id INT NOT NULL,
 total DECIMAL(10,2) NOT NULL,
 status ENUM('pending','preparing','out_for_delivery','delivered','cancelled') DEFAULT 'pending',
 created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
 INDEX(user_id),
 INDEX(created_at),
 CONSTRAINT fk_orders_user FOREIGN KEY(user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items(
 id INT AUTO_INCREMENT PRIMARY KEY,
 order_id INT NOT NULL,
 item_id INT NOT NULL,
 qty INT NOT NULL,
 price DECIMAL(10,2) NOT NULL,
 INDEX(order_id),
 INDEX(item_id),
 CONSTRAINT fk_items_order FOREIGN KEY(order_id) REFERENCES orders(id) ON DELETE CASCADE,
 CONSTRAINT fk_items_menu FOREIGN KEY(item_id) REFERENCES menu_items(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO users(name,email,password,role) VALUES
('Admin','admin@foodiehub.com', SHA2('Admin@123',256),'admin'),
('Demo User','user@foodiehub.com', SHA2('User@123',256),'user');

INSERT INTO menu_items(name,description,category,price,available) VALUES
('Margherita Pizza','Classic pizza with mozzarella and basil','Pizza',299,1),
('Pepperoni Pizza','Loaded with pepperoni and cheese','Pizza',399,1),
('Paneer Tikka Burger','Spicy paneer patty burger','Burgers',199,1),
('Chicken Shawarma','Middle eastern wrap with chicken','Wraps',249,1),
('Pasta Alfredo','Creamy white sauce pasta','Pasta',279,1),
('Chocolate Lava Cake','Warm cake with molten chocolate','Dessert',159,1),
('Cold Coffee','Chilled coffee with ice cream','Beverages',129,1);
