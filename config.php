<?php
// Database configuration
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'campus_connect');

// Site configuration
define('SITE_NAME', 'Campus Connect');
// Use relative path for better mobile/LAN compatibility
// Calculate the base path to the root of the application
$script_path = $_SERVER['SCRIPT_NAME'];
$script_dir = dirname($script_path);
// Remove /admin or any subdirectory to get to the app root
if (strpos($script_dir, '/admin') !== false) {
    $base_path = str_replace('/admin', '', $script_dir) . '/';
} elseif (strpos($script_dir, '/api') !== false) {
    $base_path = str_replace('/api', '', $script_dir) . '/';
} else {
    $base_path = $script_dir . '/';
}
// Ensure it ends with a slash
$base_path = rtrim($base_path, '/') . '/';
define('SITE_URL', $base_path);
define('GOOGLE_MAPS_API_KEY', 'AIzaSyCtGnpklRTH8YQK2s7sBgA91455x8hqwU4'); // Replace with your actual API key - Get from https://console.cloud.google.com/

// Attempt to connect to MySQL database
try {
    $pdo = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(PDOException $e) {
    die("ERROR: Could not connect to database. " . $e->getMessage());
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// MUST University Colors
define('COLOR_PRIMARY', '#004AAD');    // Blue
define('COLOR_SECONDARY', '#FFD700');  // Gold
define('COLOR_LIGHT', '#F8F9FA');      // Light gray
define('COLOR_DARK', '#1A1A1A');       // Dark
?>
