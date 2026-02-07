-- Database Creation
DROP DATABASE IF EXISTS ecommerce_project;
CREATE DATABASE ecommerce_project;
USE ecommerce_project;

-- Users Table
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'customer') DEFAULT 'customer',
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Categories Table
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE
);

-- Products Table
CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    stock_quantity INT NOT NULL DEFAULT 0,
    category_id INT,
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Orders Table
CREATE TABLE orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    total_amount DECIMAL(10, 2) NOT NULL,
    status ENUM('pending', 'shipped', 'delivered', 'canceled') DEFAULT 'pending',
    order_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order Items Table
CREATE TABLE order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT,
    product_id INT,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Dummy Data: Users (Password is 'password123' hashed with BCRYPT)
-- Note: In a real scenario, use PHP's password_hash(). Here we use a placeholder hash for demonstration or a known hash.
-- Let's assume '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi' is 'password'
INSERT INTO users (name, email, password, role, address) VALUES
('Admin User', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', 'Admin HQ, Tech City'),
('John Doe', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', '123 Main St, New York, NY'),
('Jane Smith', 'jane@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', '456 Elm St, Los Angeles, CA'),
('Alice Johnson', 'alice@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', '789 Oak St, Chicago, IL'),
('Bob Brown', 'bob@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'customer', '321 Pine St, Houston, TX');

-- Dummy Data: Categories
INSERT INTO categories (name) VALUES
('Electronics'),
('Fashion'),
('Home & Kitchen'),
('Books'),
('Sports & Outdoors'),
('Toys & Games'),
('Beauty & Personal Care'),
('Automotive');

-- Dummy Data: Products (Generating ~50 products)
INSERT INTO products (name, description, price, stock_quantity, category_id, image_url) VALUES

-- Electronics (Category ID: 1)
('Apple iPhone 14 Pro', '128GB Deep Purple, 48MP Camera', 999.00, 50, 1, 'https://images.unsplash.com/photo-1678685888221-cda773a3dcd9?w=500&q=80'),
('Samsung Galaxy S23 Ultra', 'Android Smartphone, 256GB, Phantom Black', 1199.99, 45, 1, 'https://images.unsplash.com/photo-1610945415295-d9bbf067e59c?w=500&q=80'),
('Sony WH-1000XM5', 'Wireless Noise Canceling Headphones', 348.00, 100, 1, 'https://images.unsplash.com/photo-1618366712010-f4ae9c647dcb?w=500&q=80'),
('MacBook Air M2', '13.6-inch Liquid Retina Display, 8GB RAM', 1099.00, 30, 1, 'https://images.unsplash.com/photo-1611186871348-b1ce696e52c9?w=500&q=80'),
('Nintendo Switch OLED', '7-inch OLED screen, 64GB storage', 349.00, 60, 1, 'https://images.unsplash.com/photo-1578303512597-81e6cc155b3e?w=500&q=80'),
('Canon EOS R6', 'Mirrorless Camera body only', 2499.00, 15, 1, 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?w=500&q=80'),
('Apple Watch Series 8', 'GPS, 45mm Midnight Aluminum Case', 399.00, 75, 1, 'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=500&q=80'),
('Logitech MX Master 3S', 'Performance Wireless Mouse', 99.00, 120, 1, 'https://images.unsplash.com/photo-1527864550417-7fd91fc51a46?w=500&q=80'),
('iPad Air 5th Gen', '10.9-inch display, M1 chip, 64GB', 599.00, 40, 1, 'https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?w=500&q=80'),
('JBL Flip 6', 'Portable Bluetooth Speaker, Waterproof', 129.95, 85, 1, 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=500&q=80'),

-- Fashion (Category ID: 2)
('Classic White T-Shirt', '100% Cotton, Crew Neck, Regular Fit', 19.99, 200, 2, 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=500&q=80'),
('Blue Denim Jacket', 'Vintage wash, button closure', 59.99, 60, 2, 'https://images.unsplash.com/photo-1576871337622-98d48d1cf531?w=500&q=80'),
('Nike Air Force 1', 'White Leather Sneakers', 110.00, 40, 2, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&q=80'),
('Leather Crossbody Bag', 'Brown leather, adjustable strap', 89.50, 35, 2, 'https://images.unsplash.com/photo-1548036328-c9fa89d128fa?w=500&q=80'),
('Aviator Sunglasses', 'Gold frame, green lenses', 145.00, 80, 2, 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=500&q=80'),
('Floral Summer Dress', 'Lightweight fabric, midi length', 45.00, 55, 2, 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=500&q=80'),
('Men Slim Fit Jeans', 'Dark wash, stretch denim', 49.99, 90, 2, 'https://images.unsplash.com/photo-1542272617-08f086303294?w=500&q=80'),
('Knitted Beanie', 'Wool blend, grey color', 15.00, 150, 2, 'https://images.unsplash.com/photo-1576871337632-b9aef4c17ab9?w=500&q=80'),
('Formal Leather Belt', 'Black genuine leather, silver buckle', 29.99, 100, 2, 'https://images.unsplash.com/photo-1624222247344-550fb60583dc?w=500&q=80'),
('Winter Parka Coat', 'Insulated, faux fur hood', 120.00, 25, 2, 'https://images.unsplash.com/photo-1539533018447-63fcce2678e3?w=500&q=80'),

-- Home & Kitchen (Category ID: 3)
('Stainless Steel Knife Set', '6-piece set with wooden block', 69.99, 40, 3, 'https://images.unsplash.com/photo-1593618998160-e34014e67546?w=500&q=80'),
('Non-Stick Frying Pan', '10-inch aluminum pan, ergonomic handle', 24.99, 80, 3, 'https://images.unsplash.com/photo-1588612507632-411a7f052445?w=500&q=80'),
('Espresso Coffee Maker', 'Automatic machine, milk frother', 299.00, 20, 3, 'https://images.unsplash.com/photo-1517036662719-755d64808605?w=500&q=80'),
('Ceramic Plant Pot', 'White minimal design, 8 inch', 18.00, 60, 3, 'https://images.unsplash.com/photo-1485955900006-10f4d324d411?w=500&q=80'),
('Egyptian Cotton Towels', 'Set of 4, soft and absorbent', 39.99, 50, 3, 'https://images.unsplash.com/photo-1616627561950-81f14b6b6697?w=500&q=80'),
('High-Speed Blender', 'Professional grade, 1500W motor', 149.99, 30, 3, 'https://images.unsplash.com/photo-1570222094114-28a9d8896aca?w=500&q=80'),
('Scented Soy Candle', 'Lavender and Vanilla, 10oz', 14.50, 100, 3, 'https://images.unsplash.com/photo-1603006905003-be475563bc59?w=500&q=80'),
('Modern Table Lamp', 'Wooden base, linen shade', 45.00, 45, 3, 'https://images.unsplash.com/photo-1507473888900-52a10b546db5?w=500&q=80'),
('Throw Pillow Set', 'Velvet texture, teal color', 29.99, 70, 3, 'https://images.unsplash.com/photo-1584100936595-c0654b55a2e6?w=500&q=80'),
('Robotic Vacuum Cleaner', 'Smart mapping, app control', 249.00, 25, 3, 'https://images.unsplash.com/photo-1518640467707-6811f4a6ab73?w=500&q=80'),

-- Books (Category ID: 4)
('Atomic Habits', 'James Clear - Building good habits', 16.99, 200, 4, 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=500&q=80'),
('The Alchemist', 'Paulo Coelho - A Fable About Following Your Dream', 14.99, 150, 4, 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=500&q=80'),
('Clean Code', 'Robert C. Martin - Handbook of Agile Software Craftsmanship', 42.00, 80, 4, 'https://images.unsplash.com/photo-1532012197267-da84d127e765?w=500&q=80'),
('The Great Gatsby', 'F. Scott Fitzgerald - Classic Literature', 10.99, 120, 4, 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=500&q=80'),
('Harry Potter & Sorcerers Stone', 'J.K. Rowling - Fantasy Novel', 12.50, 300, 4, 'https://images.unsplash.com/photo-1626618012641-bfbca5a31239?w=500&q=80'),
('Thinking, Fast and Slow', 'Daniel Kahneman - Psychology', 18.00, 90, 4, 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?w=500&q=80'),
('Rich Dad Poor Dad', 'Robert Kiyosaki - Personal Finance', 15.99, 180, 4, 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=500&q=80'),
('1984', 'George Orwell - Dystopian Fiction', 11.99, 140, 4, 'https://images.unsplash.com/photo-1532012197267-da84d127e765?w=500&q=80'),
('Sapiens', 'Yuval Noah Harari - A Brief History of Humankind', 19.50, 110, 4, 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=500&q=80'),
('Python Crash Course', 'Eric Matthes - Hands-on Project Based Intro', 29.95, 60, 4, 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?w=500&q=80'),

-- Sports & Outdoors (Category ID: 5)
('Yoga Mat', 'Non-slip, extra thick foam', 25.00, 100, 5, 'https://images.unsplash.com/photo-1601925260368-ae2f83cf8b7f?w=500&q=80'),
('Adjustable Dumbbells', 'Set of 2, 5-50lbs', 199.99, 20, 5, 'https://images.unsplash.com/photo-1638536532686-d610adfc8e5c?w=500&q=80'),
('Camping Tent', '4-person waterproof tent', 89.99, 30, 5, 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?w=500&q=80'),
('Hiking Backpack', '40L capacity, water resistant', 55.00, 45, 5, 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=500&q=80'),
('Tennis Racket', 'Professional graphite racket', 120.00, 25, 5, 'https://images.unsplash.com/photo-1626224583764-847890e05851?w=500&q=80'),
('Running Shoes', 'Breathable mesh, shock absorption', 75.00, 60, 5, 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=500&q=80'),
('Sleeping Bag', 'Cold weather, thermal insulation', 40.00, 50, 5, 'https://images.unsplash.com/photo-1526243796545-d0d929695c28?w=500&q=80'),
('Resistance Bands Set', '5 levels of resistance, latex', 15.99, 150, 5, 'https://images.unsplash.com/photo-1598289431512-b97b0917affc?w=500&q=80'),
('Soccer Ball', 'Size 5, professional match ball', 29.99, 80, 5, 'https://images.unsplash.com/photo-1614632537423-1e6c2e7e0aab?w=500&q=80'),
('Insulated Water Bottle', 'Stainless steel, keeps cold 24h', 22.00, 100, 5, 'https://images.unsplash.com/photo-1602143407151-511191050e83?w=500&q=80'),

-- Toys & Games (Category ID: 6)
('LEGO Classic Bricks', '484 piece creative building set', 34.99, 80, 6, 'https://images.unsplash.com/photo-1585366119957-e9730b6d0f60?w=500&q=80'),
('Monopoly Board Game', 'Classic property trading game', 19.99, 100, 6, 'https://images.unsplash.com/photo-1611195974226-a6a9be9dd763?w=500&q=80'),
('Plush Teddy Bear', 'Soft brown bear, 12 inches', 14.99, 120, 6, 'https://images.unsplash.com/photo-1559454403-b8fb87521bc7?w=500&q=80'),
('Remote Control Car', 'Off-road drifting crawler', 45.00, 40, 6, 'https://images.unsplash.com/photo-1594787318286-3d835c1d207f?w=500&q=80'),
('Jigsaw Puzzle', '1000 pieces, nature landscape', 18.00, 60, 6, 'https://images.unsplash.com/photo-1582298538104-fe2e74c2ed54?w=500&q=80'),
('Action Figure Hero', 'Collectible superhero figure', 25.00, 50, 6, 'https://images.unsplash.com/photo-1608889175123-8ee362201f81?w=500&q=80'),
('Wooden Chess Set', 'Folding board with storage', 39.99, 30, 6, 'https://images.unsplash.com/photo-1529699211952-734e80c4d42b?w=500&q=80'),
('Play-Doh Modeling Set', '20 colors variety pack', 12.99, 90, 6, 'https://images.unsplash.com/photo-1560963689-0988019cb621?w=500&q=80'),
('Uno Card Game', 'Family card game', 9.99, 200, 6, 'https://images.unsplash.com/photo-1605317765955-523190cb644c?w=500&q=80'),
('Rubiks Cube', '3x3 speed cube', 11.50, 75, 6, 'https://images.unsplash.com/photo-1539593395743-7da5ee10ff07?w=500&q=80'),

-- Beauty & Personal Care (Category ID: 7)
('Moisturizing Face Cream', 'Hydrating daily lotion with SPF', 24.00, 60, 7, 'https://images.unsplash.com/photo-1611930022073-b7a4ba5fcccd?w=500&q=80'),
('Matte Lipstick', 'Long-lasting red shade', 18.50, 100, 7, 'https://images.unsplash.com/photo-1586495777744-4413f21062fa?w=500&q=80'),
('Luxury Perfume', 'Floral scent, 50ml bottle', 85.00, 40, 7, 'https://images.unsplash.com/photo-1541643600914-78b084683601?w=500&q=80'),
('Hair Dryer', 'Ionic ceramic blow dryer', 49.99, 30, 7, 'https://images.unsplash.com/photo-1522338140262-f46f5913618a?w=500&q=80'),
('Vitamin C Serum', 'Brightening facial serum', 32.00, 50, 7, 'https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=500&q=80'),
('Makeup Brush Set', '10-piece professional brushes', 22.99, 70, 7, 'https://images.unsplash.com/photo-1596462502278-27bfdd403348?w=500&q=80'),
('Facial Cleanser', 'Gentle foaming wash', 15.00, 90, 7, 'https://images.unsplash.com/photo-1556228720-191738734e40?w=500&q=80'),
('Nail Polish Kit', '5 gel colors + top coat', 19.99, 60, 7, 'https://images.unsplash.com/photo-1604654894610-df63bc536371?w=500&q=80'),
('Sunscreen Lotion', 'SPF 50 water resistant', 14.50, 110, 7, 'https://images.unsplash.com/photo-1529940340007-8ef64ab358e2?w=500&q=80'),
('Organic Shampoo', 'Sulfate-free, Argan oil', 16.99, 80, 7, 'https://images.unsplash.com/photo-1631729371254-42c2892f0e6e?w=500&q=80'),

-- Automotive (Category ID: 8)
('Car Wax Kit', 'High gloss liquid wax', 24.99, 50, 8, 'https://images.unsplash.com/photo-1601362840469-51e4d8d58785?w=500&q=80'),
('Microfiber Cleaning Cloths', 'Pack of 12, lint-free', 14.99, 100, 8, 'https://images.unsplash.com/photo-1520340356584-7c903ccf95f8?w=500&q=80'),
('Portable Tire Inflator', '12V DC air compressor pump', 35.00, 40, 8, 'https://images.unsplash.com/photo-1550966871-3ed3c47e7188?w=500&q=80'),
('Car Dash Cam', '1080p HD recording, night vision', 59.99, 25, 8, 'https://images.unsplash.com/photo-1517153192978-b2e37c865765?w=500&q=80'),
('Leather Seat Covers', 'Universal fit, black set', 89.99, 20, 8, 'https://images.unsplash.com/photo-1563720223185-11003d516935?w=500&q=80'),
('Car Air Freshener', 'New car scent, pack of 6', 8.50, 150, 8, 'https://images.unsplash.com/photo-1585060544812-6b857c8d8029?w=500&q=80'),
('Motor Oil 5W-30', 'Full synthetic, 5 quarts', 29.99, 60, 8, 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?w=500&q=80'),
('Car Vacuum Cleaner', 'Handheld high power suction', 29.99, 45, 8, 'https://images.unsplash.com/photo-1558981403-c5f9899a28bc?w=500&q=80'),
('Phone Mount Holder', 'Dashboard and windshield suction', 12.99, 90, 8, 'https://images.unsplash.com/photo-1526628953301-3e589a6a8b74?w=500&q=80'),
('Jump Starter Pack', 'Portable battery booster', 69.99, 30, 8, 'https://images.unsplash.com/photo-1487754180451-c456f719a1fc?w=500&q=80');
-- Dummy Data: Orders (Generating ~20 orders)
INSERT INTO orders (user_id, total_amount, status, order_date) VALUES
(2, 1199.98, 'delivered', DATE_SUB(NOW(), INTERVAL 10 DAY)),
(3, 49.99, 'shipped', DATE_SUB(NOW(), INTERVAL 5 DAY)),
(4, 29.99, 'pending', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(2, 199.99, 'canceled', DATE_SUB(NOW(), INTERVAL 20 DAY)),
(5, 599.99, 'delivered', DATE_SUB(NOW(), INTERVAL 15 DAY)),
(3, 149.99, 'processing', NOW()),
(4, 89.99, 'delivered', DATE_SUB(NOW(), INTERVAL 8 DAY)),
(5, 19.99, 'shipped', DATE_SUB(NOW(), INTERVAL 3 DAY)),
(2, 399.99, 'pending', NOW()),
(3, 24.99, 'delivered', DATE_SUB(NOW(), INTERVAL 12 DAY)),
(4, 14.99, 'delivered', DATE_SUB(NOW(), INTERVAL 25 DAY)),
(5, 129.99, 'canceled', DATE_SUB(NOW(), INTERVAL 2 DAY)),
(2, 79.99, 'shipped', DATE_SUB(NOW(), INTERVAL 4 DAY)),
(3, 49.99, 'delivered', DATE_SUB(NOW(), INTERVAL 30 DAY)),
(4, 199.99, 'pending', DATE_SUB(NOW(), INTERVAL 6 HOUR)),
(5, 29.99, 'delivered', DATE_SUB(NOW(), INTERVAL 18 DAY)),
(2, 999.99, 'processing', DATE_SUB(NOW(), INTERVAL 1 HOUR)),
(3, 39.99, 'delivered', DATE_SUB(NOW(), INTERVAL 22 DAY)),
(4, 59.99, 'shipped', DATE_SUB(NOW(), INTERVAL 7 DAY)),
(5, 9.99, 'delivered', DATE_SUB(NOW(), INTERVAL 14 DAY));

-- Dummy Data: Order Items (Linking products to orders)
INSERT INTO order_items (order_id, product_id, quantity, price) VALUES
(1, 1, 1, 999.99), (1, 3, 1, 199.99),
(2, 7, 1, 49.99),
(3, 21, 1, 29.99),
(4, 9, 1, 199.99),
(5, 4, 1, 599.99),
(6, 14, 1, 149.99),
(7, 8, 1, 89.99),
(8, 6, 1, 19.99),
(9, 25, 1, 399.99),
(10, 17, 1, 24.99),
(11, 16, 1, 14.99),
(12, 13, 1, 129.99),
(13, 11, 1, 79.99),
(14, 12, 1, 49.99),
(15, 15, 1, 199.99),
(16, 29, 1, 29.99),
(17, 1, 1, 999.99),
(18, 27, 1, 39.99),
(19, 10, 1, 59.99),
(20, 31, 1, 9.99);
