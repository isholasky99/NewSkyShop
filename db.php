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
