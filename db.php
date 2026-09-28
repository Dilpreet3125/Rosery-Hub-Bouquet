<?php
// db.php
$servername = "localhost";
$username = "root";
$password = ""; // Default XAMPP password is empty
$dbname = "rosery_hub";

// Use persistent connection if possible, or at least handle timeouts better
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    // 1. Create connection to MySQL
    $conn = new mysqli($servername, $username, $password);

    // 2. Automatically create database if it doesn't exist
    $sql_db = "CREATE DATABASE IF NOT EXISTS $dbname CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
    $conn->query($sql_db);

    // 3. Select the database
    $conn->select_db($dbname);

    // --- OPTIMIZATION: Check if initialization is already done ---
    // We only check if 'products' exists as a proxy for the whole setup
    $check_bootstrap = $conn->query("SHOW TABLES LIKE 'products'");
    
    if ($check_bootstrap->num_rows === 0) {
        // Run full bootstrapping logic only if products table is missing
        
        // 2. Automatically create 'users' table
        $conn->query("CREATE TABLE IF NOT EXISTS users (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            user_id VARCHAR(50) NOT NULL UNIQUE,
            name VARCHAR(100) NOT NULL,
            email VARCHAR(100) NOT NULL UNIQUE,
            phone VARCHAR(20) DEFAULT NULL,
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // 3. Automatically create 'orders' table
        $conn->query("CREATE TABLE IF NOT EXISTS orders (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            user_id VARCHAR(50) NOT NULL,
            title VARCHAR(20) DEFAULT NULL,
            recipient_name VARCHAR(100) NOT NULL,
            delivery_country VARCHAR(100) DEFAULT 'India',
            street_address VARCHAR(255) NOT NULL,
            house_apartment VARCHAR(255) NOT NULL,
            pincode VARCHAR(20) NOT NULL,
            city VARCHAR(100) NOT NULL,
            state VARCHAR(100) DEFAULT NULL,
            phone VARCHAR(20) NOT NULL,
            alternate_phone VARCHAR(20) DEFAULT NULL,
            email VARCHAR(100) DEFAULT NULL,
            address_type VARCHAR(50) DEFAULT 'Home',
            address_tag VARCHAR(100) DEFAULT NULL,
            special_message TEXT DEFAULT NULL,
            delivery_date VARCHAR(50) DEFAULT NULL,
            handling_fee DECIMAL(10,2) DEFAULT '25.00',
            cart_json TEXT DEFAULT NULL,
            total_amount DECIMAL(10,2) DEFAULT '0.00',
            payment_method VARCHAR(100) DEFAULT 'Cash on Delivery',
            status VARCHAR(20) DEFAULT 'Pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // 4. Automatically create 'saved_addresses' table
        $conn->query("CREATE TABLE IF NOT EXISTS saved_addresses (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            user_id VARCHAR(50) NOT NULL,
            title VARCHAR(20) DEFAULT NULL,
            recipient_name VARCHAR(100) NOT NULL,
            street_address VARCHAR(255) NOT NULL,
            house_apartment VARCHAR(255) NOT NULL,
            pincode VARCHAR(20) NOT NULL,
            city VARCHAR(100) NOT NULL,
            state VARCHAR(100) DEFAULT NULL,
            phone VARCHAR(20) NOT NULL,
            alternate_phone VARCHAR(20) DEFAULT NULL,
            email VARCHAR(100) DEFAULT NULL,
            address_type VARCHAR(50) DEFAULT 'Home',
            address_tag VARCHAR(100) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // 5. Automatically create 'products' table
        $conn->query("CREATE TABLE IF NOT EXISTS products (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            product_slug VARCHAR(50) UNIQUE NOT NULL,
            title VARCHAR(100) NOT NULL,
            price DECIMAL(10,2) NOT NULL,
            images JSON NOT NULL,
            description TEXT NOT NULL,
            care_guide TEXT NOT NULL,
            is_bestseller TINYINT(1) DEFAULT 0
        )");

        // 6. Automatically create 'contact_messages' table
        $conn->query("CREATE TABLE IF NOT EXISTS contact_messages (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            firstname VARCHAR(100) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            city VARCHAR(100) NOT NULL,
            subject TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // 7. Automatically create 'admins' table
        $conn->query("CREATE TABLE IF NOT EXISTS admins (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            username VARCHAR(50) NOT NULL UNIQUE,
            email VARCHAR(100) NOT NULL UNIQUE,
            password_hash VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");

        // 9. Automatically create 'reviews' table
        $conn->query("CREATE TABLE IF NOT EXISTS reviews (
            id INT(11) AUTO_INCREMENT PRIMARY KEY,
            product_id VARCHAR(50) NOT NULL,
            user_id VARCHAR(50) NOT NULL,
            rating INT(1) NOT NULL,
            review_text TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
    }

    // Always check for Admin seed if connected
    if ($conn->ping()) {
        $check_admin = $conn->query("SELECT id FROM admins LIMIT 1");
        if ($check_admin->num_rows === 0) {
            $default_admin_user = "admin";
            $default_admin_email = "admin@roseryhub.com";
            $default_admin_pass = password_hash("admin123", PASSWORD_BCRYPT);
            $conn->query("INSERT INTO admins (username, email, password_hash) VALUES ('$default_admin_user', '$default_admin_email', '$default_admin_pass')");
        }
    }

    // Set charset to utf8mb4
    $conn->set_charset("utf8mb4");

} catch (Exception $e) {
    // Graceful error if MySQL is down
    echo "<div style='padding:20px; background:#fff5f5; color:#c53030; border:1px solid #feb2b2; border-radius:8px; font-family:sans-serif; margin:20px;'>";
    echo "<h3 style='margin-top:0;'>Database Connection Error</h3>";
    echo "<p>We are having trouble connecting to the database. Please ensure your <strong>XAMPP MySQL service</strong> is running.</p>";
    echo "<small>Technical Details: " . $e->getMessage() . "</small>";
    echo "</div>";
    exit;
}

// Helper Functions
function getUserById($conn, $userId) {
    $stmt = $conn->prepare("SELECT * FROM users WHERE user_id = ?");
    if ($stmt) {
        $stmt->bind_param("s", $userId);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    return null;
}

function getProductsJson($conn) {
    $productsData = [];
    $res = $conn->query("SELECT * FROM products");
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $images = json_decode($row['images'], true);
            if (!is_array($images)) $images = [];
            
            $productsData[$row['product_slug']] = [
                'title' => $row['title'],
                'price' => (float)$row['price'],
                'images'=> $images,
                'desc' => $row['description'],
                'care' => $row['care_guide']
            ];
        }
    }
    return json_encode($productsData);
}
?>
