<?php
// Database Connection Configuration
$host = 'localhost';
$dbname = 'newskyshop';
$username = 'root';
$password = '';

try {
    // Connect to MySQL without a specific database first so we can create it if necessary.
    $pdo = new PDO("mysql:host=$host;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    // Create database if it doesn't exist.
    $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo->exec("USE `$dbname`");

    // Optionally initialize schema from database.sql if the file exists and the database is empty.
    $schemaFile = __DIR__ . '/database.sql';
    $schemaNeeded = false;
    try {
        $checkStmt = $pdo->query("SHOW TABLES LIKE 'users'");
        $schemaNeeded = $checkStmt && $checkStmt->rowCount() === 0;
    } catch (PDOException $e) {
        $schemaNeeded = true;
    }

    if ($schemaNeeded && file_exists($schemaFile)) {
        $schemaSql = file_get_contents($schemaFile);
        if ($schemaSql !== false) {
            // Remove comments and execute each statement.
            $schemaSql = preg_replace('/--.*\n/', '', $schemaSql);
            $statements = array_filter(array_map('trim', explode(';', $schemaSql)));
            foreach ($statements as $statement) {
                if ($statement !== '') {
                    $pdo->exec($statement);
                }
            }
        }
    }

    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS admins (
            id INT AUTO_INCREMENT PRIMARY KEY,
            first_name VARCHAR(100) NOT NULL,
            last_name VARCHAR(100) NOT NULL,
            email VARCHAR(255) NOT NULL UNIQUE,
            phone VARCHAR(20) NOT NULL,
            password VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        try {
            $migrateStmt = $pdo->query("SELECT first_name, last_name, email, phone, password FROM users WHERE role = 'admin'");
            if ($migrateStmt) {
                $insertStmt = $pdo->prepare("INSERT IGNORE INTO admins (first_name, last_name, email, phone, password) VALUES (?, ?, ?, ?, ?)");
                while ($row = $migrateStmt->fetch()) {
                    $insertStmt->execute([$row['first_name'], $row['last_name'], $row['email'], $row['phone'], $row['password']]);
                }
            }
        } catch (PDOException $e) {
            // ignore if users.role does not exist or no old admin rows exist
        }
    } catch (PDOException $e) {
        // ignore admin table creation issues here; the normal user database should still be available
    }

    // Ensure products table has a rating column (1-5 scale)
    try {
        $colCheck = $pdo->query("SHOW COLUMNS FROM products LIKE 'rating'");
        if ($colCheck && $colCheck->rowCount() === 0) {
            $pdo->exec("ALTER TABLE products ADD COLUMN rating INT NOT NULL DEFAULT 0");
        }
    } catch (PDOException $e) {
        // ignore if products table doesn't exist yet
    }

    // Create properties table for Buy/Sell/Rent listings
    try {
        $pdo->exec("CREATE TABLE IF NOT EXISTS properties (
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
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

        // Seed sample properties if table is empty
        $propCount = $pdo->query("SELECT COUNT(*) FROM properties")->fetchColumn();
        if ((int)$propCount === 0) {
            $pdo->exec("INSERT INTO properties (title, description, price, listing_type, property_type, location, bedrooms, bathrooms, area_sqft, image_url, featured) VALUES
                ('Modern 4-Bedroom Duplex', 'Luxurious 4-bedroom duplex with modern finishes, spacious living areas, and a private garden. Located in a serene estate with 24/7 security.', 45000000.00, 'buy', 'Duplex', 'Lekki, Lagos', 4, 4, 3200, 'https://images.unsplash.com/photo-1564013799919-ab600027ffc6?w=600&h=400&fit=crop', 1),
                ('3-Bedroom Bungalow', 'Well-built 3-bedroom bungalow with quality finishes, large compound, and modern amenities. Perfect for families.', 25000000.00, 'buy', 'Bungalow', 'Ilorin, Kwara', 3, 2, 1800, 'https://images.unsplash.com/photo-1518780664697-55e3ad937233?w=600&h=400&fit=crop', 1),
                ('5-Bedroom Mansion', 'Exquisite 5-bedroom mansion with swimming pool, home cinema, gym, and boys quarters. Premium luxury living.', 120000000.00, 'buy', 'Mansion', 'Ikoyi, Lagos', 5, 6, 5500, 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=600&h=400&fit=crop', 1),
                ('2-Bedroom Apartment', 'Newly built 2-bedroom apartment with excellent finishes in a gated estate. Close to major roads and amenities.', 18000000.00, 'buy', 'Apartment', 'Abuja, FCT', 2, 2, 1200, 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=600&h=400&fit=crop', 0),
                ('Commercial Office Space', 'Prime commercial office space in the heart of the business district. Open floor plan with modern facilities.', 55000000.00, 'buy', 'Commercial', 'Victoria Island, Lagos', 0, 2, 4000, 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?w=600&h=400&fit=crop', 0),
                ('4-Bedroom Terrace', 'Contemporary 4-bedroom terrace duplex with BQ in a well-planned estate. Smart home features included.', 38000000.00, 'buy', 'Terrace', 'Ikeja GRA, Lagos', 4, 3, 2800, 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&h=400&fit=crop', 0),
                ('3-Bedroom Flat for Sale', 'Owner selling a well-maintained 3-bedroom flat with all rooms en-suite. Quiet neighborhood, good road network.', 22000000.00, 'sell', 'Flat', 'Ibadan, Oyo', 3, 3, 1600, 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?w=600&h=400&fit=crop', 1),
                ('Land - 2 Plots', 'Two plots of land with valid C of O in a fast-developing area. Suitable for residential or commercial development.', 15000000.00, 'sell', 'Land', 'Epe, Lagos', 0, 0, 12000, 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?w=600&h=400&fit=crop', 1),
                ('4-Bedroom Detached House', 'Selling a fully detached 4-bedroom house with modern interior, ample parking, and landscaped garden.', 50000000.00, 'sell', 'Detached House', 'Magodo, Lagos', 4, 4, 3500, 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&h=400&fit=crop', 1),
                ('Warehouse Space', 'Large warehouse space suitable for manufacturing, storage, or distribution. Access to major highways.', 80000000.00, 'sell', 'Warehouse', 'Agbara, Ogun', 0, 1, 10000, 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?w=600&h=400&fit=crop', 0),
                ('Studio Apartment', 'Compact studio apartment perfect for single professionals or students. Furnished and ready to move in.', 8000000.00, 'sell', 'Studio', 'Yaba, Lagos', 1, 1, 500, 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=600&h=400&fit=crop', 0),
                ('Semi-Detached Duplex', 'Beautiful semi-detached duplex with premium finishes. Gated community with recreational facilities.', 42000000.00, 'sell', 'Semi-Detached', 'Ajah, Lagos', 4, 3, 3000, 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=600&h=400&fit=crop', 0),
                ('3-Bedroom Flat for Rent', 'Spacious 3-bedroom flat available for rent in a quiet and secure estate. All rooms en-suite with fitted kitchen.', 1500000.00, 'rent', 'Flat', 'Surulere, Lagos', 3, 3, 1500, 'https://images.unsplash.com/photo-1493809842364-78817add7ffb?w=600&h=400&fit=crop', 1),
                ('2-Bedroom Apartment for Rent', 'Modern 2-bedroom apartment with 24/7 power supply, swimming pool, and gym access. Serviced estate.', 2500000.00, 'rent', 'Apartment', 'Lekki Phase 1, Lagos', 2, 2, 1100, 'https://images.unsplash.com/photo-1560449752-3fd4bdbe5b76?w=600&h=400&fit=crop', 1),
                ('Office Space for Rent', 'Premium office space available for rent. Fully air-conditioned with high-speed internet and parking.', 3000000.00, 'rent', 'Office', 'Ikoyi, Lagos', 0, 1, 2000, 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=600&h=400&fit=crop', 1),
                ('1-Bedroom Mini Flat', 'Cozy 1-bedroom mini flat in a secure compound. Water and prepaid meter available. Close to bus stop.', 500000.00, 'rent', 'Mini Flat', 'Ogba, Lagos', 1, 1, 600, 'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=600&h=400&fit=crop', 0),
                ('Shop Space for Rent', 'Well-positioned shop space in a busy commercial area. Ideal for retail business.', 800000.00, 'rent', 'Shop', 'Ilorin, Kwara', 0, 0, 400, 'https://images.unsplash.com/photo-1441986300917-64674bd600d8?w=600&h=400&fit=crop', 0),
                ('4-Bedroom Duplex for Rent', 'Elegant 4-bedroom duplex available for rent in a premium estate. Comes with BQ and ample parking.', 5000000.00, 'rent', 'Duplex', 'Abuja, FCT', 4, 4, 3200, 'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=600&h=400&fit=crop', 0)
            ");
        }
    } catch (PDOException $e) {
        // ignore property table creation issues
    }
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Helper function to check if a customer user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Helper function to get the current customer user
function getCurrentUser() {
    global $pdo;
    if (!isLoggedIn()) {
        return null;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT id, first_name, last_name, email, phone FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

// Helper function to check if an admin user is logged in
function isAdminLoggedIn() {
    return isset($_SESSION['admin_id']);
}

// Helper function to get the current admin user
function getCurrentAdmin() {
    global $pdo;
    if (!isAdminLoggedIn()) {
        return null;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT id, first_name, last_name, email, phone FROM admins WHERE id = ?");
        $stmt->execute([$_SESSION['admin_id']]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

// Helper function to redirect
function redirect($url) {
    header("Location: $url");
    exit();
}
?>
