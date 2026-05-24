-- NewSkyShop Database Schema
-- Create database if not exists
CREATE DATABASE IF NOT EXISTS newskyshop;
USE newskyshop;

-- Users table for authentication
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(50) NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Admins table for separate admin accounts
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(10, 2) NOT NULL,
    original_price DECIMAL(10, 2),
    category VARCHAR(100),
    image_url VARCHAR(500),
    sku VARCHAR(100) UNIQUE,
    stock INT DEFAULT 0,
    rating INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Orders table
CREATE TABLE IF NOT EXISTS orders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    order_number VARCHAR(50) UNIQUE NOT NULL,
    total_amount DECIMAL(10, 2) NOT NULL,
    shipping_amount DECIMAL(10, 2) DEFAULT 0,
    status ENUM('pending', 'processing', 'shipped', 'delivered', 'cancelled') DEFAULT 'pending',
    payment_method VARCHAR(50),
    payment_status ENUM('pending', 'paid', 'failed') DEFAULT 'pending',
    shipping_address TEXT,
    billing_address TEXT,
    order_notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Order items table
CREATE TABLE IF NOT EXISTS order_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    order_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

-- Wishlist table
CREATE TABLE IF NOT EXISTS wishlist (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_wishlist (user_id, product_id)
);

-- Cart table (for persistent cart storage)
CREATE TABLE IF NOT EXISTS cart (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    product_id INT NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cart (user_id, product_id)
);

-- Insert sample products
INSERT INTO products (name, description, price, original_price, category, image_url, sku, stock) VALUES
('Breathable Sneakers', 'Step out in style and comfort with our Breathable Sneakers. Designed with premium mesh material that ensures maximum airflow, these sneakers keep your feet cool and fresh all day long.', 12000.00, 18000.00, 'Footwear', 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=600&h=600&fit=crop', 'SHOE-BREATH-001', 50),
('Running Sport Shoes', 'High-performance running shoes designed for athletes and fitness enthusiasts.', 22000.00, 30000.00, 'Footwear', 'https://images.unsplash.com/photo-1608231387042-66d1773070a5?w=600&h=600&fit=crop', 'SHOE-SPORT-007', 30),
('Classic Denim Jacket', 'Timeless denim jacket perfect for casual outings.', 28000.00, 38000.00, 'Men\'s Fashion', 'https://images.unsplash.com/photo-1551028719-00167b16eac5?w=600&h=600&fit=crop', 'JACKET-DENIM-005', 25),
('Elegant Handbag', 'Stylish handbag for everyday use.', 15000.00, NULL, 'Accessories', 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?w=600&h=600&fit=crop', 'BAG-ELEG-006', 40),
('Summer Floral Dress', 'Beautiful floral dress perfect for summer occasions.', 18000.00, NULL, 'Women\'s Fashion', 'https://images.unsplash.com/photo-1572804013309-59a88b7e92f1?w=600&h=600&fit=crop', 'DRESS-FLOR-008', 20),
('Vogue Quality Wear', 'Premium quality wear for fashion-forward individuals.', 25000.00, 35000.00, 'Men\'s Fashion', 'https://images.unsplash.com/photo-1485968579580-b6d095142e6e?w=600&h=600&fit=crop', 'WEAR-VOGUE-002', 35);

-- Properties table for Buy/Sell/Rent listings
CREATE TABLE IF NOT EXISTS properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    description TEXT,
    price DECIMAL(15, 2) NOT NULL,
    listing_type ENUM('buy', 'sell', 'rent') NOT NULL,
    property_type VARCHAR(100) NOT NULL,
    location VARCHAR(255) NOT NULL,
    bedrooms INT DEFAULT 0,
    bathrooms INT DEFAULT 0,
    area_sqft INT DEFAULT 0,
    image_url VARCHAR(500),
    featured TINYINT(1) DEFAULT 0,
    status ENUM('available', 'sold', 'rented') DEFAULT 'available',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Sample Buy properties
INSERT INTO properties (title, description, price, listing_type, property_type, location, bedrooms, bathrooms, area_sqft, image_url, featured) VALUES
('Modern 4-Bedroom Duplex', 'Luxurious 4-bedroom duplex with modern finishes, spacious living areas, and a private garden. Located in a serene estate with 24/7 security.', 45000000.00, 'buy', 'Duplex', 'Lekki, Lagos', 4, 4, 3200, 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=600&h=400&fit=crop', 1),
('3-Bedroom Bungalow', 'Well-built 3-bedroom bungalow with quality finishes, large compound, and modern amenities. Perfect for families.', 25000000.00, 'buy', 'Bungalow', 'Ilorin, Kwara', 3, 2, 1800, 'https://images.unsplash.com/photo-1518780664697-55e3ad937233?w=600&h=400&fit=crop', 1),
('5-Bedroom Mansion', 'Exquisite 5-bedroom mansion with swimming pool, home cinema, gym, and boys quarters. Premium luxury living.', 120000000.00, 'buy', 'Mansion', 'Ikoyi, Lagos', 5, 6, 5500, 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=600&h=400&fit=crop', 1),
('2-Bedroom Apartment', 'Newly built 2-bedroom apartment with excellent finishes in a gated estate. Close to major roads and amenities.', 18000000.00, 'buy', 'Apartment', 'Abuja, FCT', 2, 2, 1200, 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&h=400&fit=crop', 0),
('Commercial Office Space', 'Prime commercial office space in the heart of the business district. Open floor plan with modern facilities.', 55000000.00, 'buy', 'Commercial', 'Victoria Island, Lagos', 0, 2, 4000, 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=600&h=400&fit=crop', 0),
('4-Bedroom Terrace', 'Contemporary 4-bedroom terrace duplex with BQ in a well-planned estate. Smart home features included.', 38000000.00, 'buy', 'Terrace', 'Ikeja GRA, Lagos', 4, 3, 2800, 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&h=400&fit=crop', 0),

-- Sample Sell properties
('3-Bedroom Flat for Sale', 'Owner selling a well-maintained 3-bedroom flat with all rooms en-suite. Quiet neighborhood, good road network.', 22000000.00, 'sell', 'Flat', 'Ibadan, Oyo', 3, 3, 1600, 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=600&h=400&fit=crop', 1),
('Land - 2 Plots', 'Two plots of land with valid C of O in a fast-developing area. Suitable for residential or commercial development.', 15000000.00, 'sell', 'Land', 'Epe, Lagos', 0, 0, 12000, 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=600&h=400&fit=crop', 1),
('4-Bedroom Detached House', 'Selling a fully detached 4-bedroom house with modern interior, ample parking, and landscaped garden.', 50000000.00, 'sell', 'Detached House', 'Magodo, Lagos', 4, 4, 3500, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&h=400&fit=crop', 1),
('Warehouse Space', 'Large warehouse space suitable for manufacturing, storage, or distribution. Access to major highways.', 80000000.00, 'sell', 'Warehouse', 'Agbara, Ogun', 0, 1, 10000, 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=600&h=400&fit=crop', 0),
('Studio Apartment', 'Compact studio apartment perfect for single professionals or students. Furnished and ready to move in.', 8000000.00, 'sell', 'Studio', 'Yaba, Lagos', 1, 1, 500, 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=600&h=400&fit=crop', 0),
('Semi-Detached Duplex', 'Beautiful semi-detached duplex with premium finishes. Gated community with recreational facilities.', 42000000.00, 'sell', 'Semi-Detached', 'Ajah, Lagos', 4, 3, 3000, 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=600&h=400&fit=crop', 0),

-- Sample Rent properties
('3-Bedroom Flat for Rent', 'Spacious 3-bedroom flat available for rent in a quiet and secure estate. All rooms en-suite with fitted kitchen.', 1500000.00, 'rent', 'Flat', 'Surulere, Lagos', 3, 3, 1500, 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=600&h=400&fit=crop', 1),
('2-Bedroom Apartment for Rent', 'Modern 2-bedroom apartment with 24/7 power supply, swimming pool, and gym access. Serviced estate.', 2500000.00, 'rent', 'Apartment', 'Lekki Phase 1, Lagos', 2, 2, 1100, 'https://images.unsplash.com/photo-1560449752-3fd4bdbe5b76?w=600&h=400&fit=crop', 1),
('Office Space for Rent', 'Premium office space available for rent. Fully air-conditioned with high-speed internet and parking.', 3000000.00, 'rent', 'Office', 'Ikoyi, Lagos', 0, 1, 2000, 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=600&h=400&fit=crop', 1),
('1-Bedroom Mini Flat', 'Cozy 1-bedroom mini flat in a secure compound. Water and prepaid meter available. Close to bus stop.', 500000.00, 'rent', 'Mini Flat', 'Ogba, Lagos', 1, 1, 600, 'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=600&h=400&fit=crop', 0),
('Shop Space for Rent', 'Well-positioned shop space in a busy commercial area. Ideal for retail business.', 800000.00, 'rent', 'Shop', 'Ilorin, Kwara', 0, 0, 400, 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=600&h=400&fit=crop', 0),
('4-Bedroom Duplex for Rent', 'Elegant 4-bedroom duplex available for rent in a premium estate. Comes with BQ and ample parking.', 5000000.00, 'rent', 'Duplex', 'Abuja, FCT', 4, 4, 3200, 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=600&h=400&fit=crop', 0);
