<?php
// Database configuration - Using PostgreSQL on Replit
$databaseUrl = getenv('DATABASE_URL');
if ($databaseUrl) {
    $dbParts = parse_url($databaseUrl);
    define('DB_HOST', $dbParts['host']);
    define('DB_USER', $dbParts['user']);
    define('DB_PASS', $dbParts['pass']);
    define('DB_NAME', ltrim($dbParts['path'], '/'));
    define('DB_PORT', isset($dbParts['port']) ? $dbParts['port'] : '5432');
} else {
    // Fallback configuration
    define('DB_HOST', getenv('PGHOST') ?: 'localhost');
    define('DB_USER', getenv('PGUSER') ?: 'postgres');
    define('DB_PASS', getenv('PGPASSWORD') ?: '');
    define('DB_NAME', getenv('PGDATABASE') ?: 'pinepau');
    define('DB_PORT', getenv('PGPORT') ?: '5432');
}

// Admin credentials for Pinepao
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'pinepao123'); // Change this in production

// WhatsApp configuration for Pinepao
define('WHATSAPP_NUMBER', '+62123456789'); // Replace with actual WhatsApp business number

// Social media links for Pinepao
define('FACEBOOK_URL', 'https://facebook.com/pinepao');
define('INSTAGRAM_URL', 'https://instagram.com/pinepao');
define('TWITTER_URL', 'https://twitter.com/pinepao');

// Upload configuration
define('UPLOAD_DIR', 'uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB

// Site configuration for Pinepao
define('SITE_NAME', 'Pinepao - Bakpao Isi Coklat');
define('SITE_URL', getenv('REPL_SLUG') ? 'https://' . getenv('REPL_SLUG') . '.' . getenv('REPL_OWNER') . '.repl.co' : 'http://localhost:5000');

// Create database connection
try {
    // Always use individual components for PostgreSQL connection
    $dsn = "pgsql:host=" . DB_HOST . ";port=" . DB_PORT . ";dbname=" . DB_NAME . ";sslmode=require";
    $pdo = new PDO($dsn, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create tables if they don't exist
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS products (
            id SERIAL PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            description TEXT,
            price DECIMAL(10, 2) NOT NULL,
            category VARCHAR(100) NOT NULL,
            image VARCHAR(255),
            status VARCHAR(20) DEFAULT 'active',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )
    ");
    
    // Insert sample products if table is empty
    $stmt = $pdo->query("SELECT COUNT(*) FROM products");
    if ($stmt->fetchColumn() == 0) {
        $sampleProducts = [
            ['Pinepao Coklat Classic', 'Bakpao lembut dengan isian coklat lezat yang meleleh di mulut', 12000, 'Classic', NULL],
            ['Pinepao Coklat Keju', 'Perpaduan coklat dan keju yang sempurna dalam balutan bakpao lembut', 15000, 'Featured', NULL],
            ['Pinepao Coklat Kacang', 'Coklat dan kacang yang renyah memberikan sensasi berbeda', 13000, 'Special', NULL],
            ['Pinepao Coklat Matcha', 'Kombinasi unik coklat dan matcha untuk pengalaman rasa baru', 16000, 'Featured', NULL],
            ['Pinepao Coklat Oreo', 'Isian coklat dengan serpihan oreo yang crispy', 14000, 'Special', NULL]
        ];
        
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, category, image) VALUES (?, ?, ?, ?, ?)");
        foreach ($sampleProducts as $product) {
            $stmt->execute($product);
        }
    }
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Start session
session_start();
?>