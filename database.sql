-- Create database
CREATE DATABASE IF NOT EXISTS food_order_db;

-- Use the database
USE food_order_db;

-- Create menu table
CREATE TABLE IF NOT EXISTS menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    price DECIMAL(10,2) NOT NULL,
    category VARCHAR(50) NOT NULL,
    image VARCHAR(255) DEFAULT 'default.jpg'
);

-- Create orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    customer_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    address TEXT NOT NULL,
    total_amount DECIMAL(10,2) NOT NULL,
    status VARCHAR(50) DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Create order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    food_name VARCHAR(100) NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

-- Insert sample food items
INSERT INTO menu (name, description, price, category) VALUES
('Margherita Pizza', 'Classic pizza with tomato sauce, mozzarella, and fresh basil', 12.99, 'Pizza'),
('Pepperoni Pizza', 'Loaded with spicy pepperoni and melted cheese', 14.99, 'Pizza'),
('BBQ Chicken Pizza', 'Grilled chicken, BBQ sauce, red onion, and cilantro', 15.99, 'Pizza'),
('Classic Burger', 'Beef patty with lettuce, tomato, onion, and special sauce', 9.99, 'Burger'),
('Cheese Burger', 'Double cheese patty with pickles and mustard', 11.99, 'Burger'),
('Chicken Burger', 'Crispy chicken breast with mayo and coleslaw', 10.99, 'Burger'),
('Caesar Salad', 'Romaine lettuce, croutons, parmesan, and Caesar dressing', 7.99, 'Salad'),
('Greek Salad', 'Tomatoes, cucumbers, olives, feta cheese with olive oil', 8.99, 'Salad'),
('French Fries', 'Crispy golden fries with ketchup', 4.99, 'Sides'),
('Garlic Bread', 'Toasted bread with garlic butter and herbs', 3.99, 'Sides'),
('Coca Cola', 'Classic cold Coca Cola 330ml', 2.49, 'Drinks'),
('Fresh Lemonade', 'Freshly squeezed lemon juice with mint', 3.99, 'Drinks'),
('Chocolate Cake', 'Rich chocolate layer cake with ganache', 6.99, 'Dessert'),
('Tiramisu', 'Italian coffee-flavored layered dessert', 7.99, 'Dessert');