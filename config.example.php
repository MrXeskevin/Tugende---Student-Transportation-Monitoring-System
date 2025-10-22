<?php
// Database configuration
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'your_username');
define('DB_PASSWORD', 'your_password');
define('DB_NAME', 'campus_connect');

// Google Maps API Key
define('GOOGLE_MAPS_API_KEY', 'your_google_maps_api_key');

// Application settings
define('SITE_NAME', 'Campus Connect');
define('SITE_URL', 'http://localhost/campus-connect');
define('ADMIN_EMAIL', 'admin@example.com');

// Email configuration
define('SMTP_HOST', 'smtp.example.com');
define('SMTP_USERNAME', 'noreply@example.com');
define('SMTP_PASSWORD', 'your_email_password');
define('SMTP_PORT', 587);
define('SMTP_SECURE', 'tls');

// Security settings
define('HASH_COST', 12); // bcrypt cost factor
define('SESSION_TIMEOUT', 1800); // 30 minutes

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('Africa/Kampala');

// Include the main config file if it exists
if (file_exists(__DIR__ . '/config.php')) {
    require_once __DIR__ . '/config.php';
}

// Database connection
try {
    $pdo = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("ERROR: Could not connect. " . $e->getMessage());
}
?>
