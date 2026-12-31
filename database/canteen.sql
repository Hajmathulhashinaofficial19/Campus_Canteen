SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS canteen_figma CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE canteen_figma;

CREATE TABLE IF NOT EXISTS foods (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  category VARCHAR(60) NOT NULL,
  description VARCHAR(255) DEFAULT '',
  emoji VARCHAR(20) DEFAULT '🍽',
  price DECIMAL(10,2) NOT NULL,
  image VARCHAR(100) DEFAULT NULL,
  available TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS orders (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_no VARCHAR(30) NOT NULL UNIQUE,
  student_name VARCHAR(100) NOT NULL,
  student_id VARCHAR(40) NOT NULL,
  phone VARCHAR(20) NOT NULL,
  notes VARCHAR(500) DEFAULT '',
  total DECIMAL(10,2) NOT NULL,
  status ENUM('Pending','Preparing','Ready','Completed','Cancelled') NOT NULL DEFAULT 'Pending',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS order_items (
  id INT AUTO_INCREMENT PRIMARY KEY,
  order_id INT NOT NULL,
  food_id INT NULL,
  food_name VARCHAR(120) NOT NULL,
  quantity INT NOT NULL,
  unit_price DECIMAL(10,2) NOT NULL,
  CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
  CONSTRAINT fk_order_items_food FOREIGN KEY (food_id) REFERENCES foods(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(60) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Menu items (12)
INSERT INTO foods (name,category,description,emoji,price,image) VALUES
('Chicken Burger','Snacks','Juicy chicken patty with fresh veggies','🍔',80,'burger.jpg'),
('Veg Fried Rice','Lunch','Flavorful rice with mixed vegetables','🍚',70,'rice.jpg'),
('Veg Noodles','Lunch','Stir fried noodles with vegetables','🍜',60,'noodles.jpg'),
('Lime Juice','Drinks','Fresh lime with a hint of mint','🍋',30,'lime.jpg'),
('Masala Dosa','Breakfast','Crispy dosa with chutney and sambar','🥞',50,NULL),
('Poha','Breakfast','Fresh poha with peanuts and lemon','🍲',25,NULL),
('Veg Sandwich','Snacks','Grilled vegetable sandwich','🥪',40,NULL),
('Samosa','Snacks','Crispy potato-filled samosa','🥟',15,NULL),
('Veg Thali','Lunch','Rice, chapati, dal and sabzi','🍛',80,NULL),
('Paneer Roll','Snacks','Soft roll filled with paneer','🌯',60,NULL),
('Tea','Drinks','Freshly brewed tea','☕',10,NULL),
('Lemon Juice','Drinks','Refreshing lemon drink','🍹',20,NULL);

-- Sample orders for the dashboard
INSERT INTO orders (order_no,student_name,student_id,phone,total,status) VALUES
('ORD-001','Arun Kumar N','S001','9000000001',210,'Pending'),
('ORD-002','Priya S','S002','9000000002',150,'Preparing'),
('ORD-003','Rahul K','S003','9000000003',90,'Ready'),
('ORD-004','Divya M','S004','9000000004',120,'Completed');
INSERT INTO order_items (order_id,food_id,food_name,quantity,unit_price) VALUES
(1,1,'Chicken Burger',1,80),(1,2,'Veg Fried Rice',1,70),(1,3,'Veg Noodles',1,60),
(2,2,'Veg Fried Rice',1,70),(2,1,'Chicken Burger',1,80),
(3,3,'Veg Noodles',1,60),(3,4,'Lime Juice',1,30),
(4,3,'Veg Noodles',2,60);

-- Demo admin: username admin, password password.
-- Change this password immediately. This hash is for the initial demo account.
INSERT INTO admins (username,password_hash) VALUES
('admin','$2y$10$rDvM9jRbtn/Hd5xB/qqGV.V9Ltfx0RnNSN.Gu7Q1jftM4TBMv2oVC');
