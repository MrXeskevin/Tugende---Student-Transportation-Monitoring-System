<?php
// Validation and utility functions

// Validate email
function validateEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL);
}

// Validate password (minimum 6 characters, at least one uppercase, one number)
function validatePassword($password) {
    return preg_match('/^(?=.*[A-Z])(?=.*\d).{6,}$/', $password);
}

// Validate name (letters, spaces, hyphens only)
function validateName($name) {
    return preg_match('/^[a-zA-Z\s\-]{2,100}$/', $name);
}

// Validate student ID
function validateStudentId($id) {
    return preg_match('/^[A-Z0-9]{6,20}$/', $id);
}

// Hash password
function hashPassword($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

// Verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Sanitize input
function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}

// Check if user is logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Check if user is admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Redirect to login if not logged in
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: " . SITE_URL . "login.php");
        exit();
    }
}

// Redirect to admin if not admin
function requireAdmin() {
    if (!isAdmin()) {
        header("Location: " . SITE_URL . "dashboard.php");
        exit();
    }
}

// Get user by ID
function getUserById($pdo, $user_id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    return $stmt->fetch();
}

// Get all buses
function getAllBuses($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM buses ORDER BY bus_name ASC");
    $stmt->execute();
    return $stmt->fetchAll();
}

// Get all routes
function getAllRoutes($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM routes ORDER BY route_name ASC");
    $stmt->execute();
    return $stmt->fetchAll();
}

// Get all schedules with bus and route info
function getAllSchedules($pdo) {
    $stmt = $pdo->prepare("
        SELECT s.*, b.bus_name, b.plate_number, r.route_name, r.start_point, r.end_point
        FROM schedules s
        JOIN buses b ON s.bus_id = b.bus_id
        JOIN routes r ON s.route_id = r.route_id
        ORDER BY s.departure_time ASC
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

// Get notifications
function getNotifications($pdo, $limit = 10) {
    $limit = (int)$limit; // Cast to integer for LIMIT clause
    $stmt = $pdo->prepare("
        SELECT * FROM notifications
        ORDER BY created_at DESC
        LIMIT {$limit}
    ");
    $stmt->execute();
    return $stmt->fetchAll();
}

// Get pickup points for a route
function getPickupPoints($pdo, $route_id) {
    $stmt = $pdo->prepare("
        SELECT * FROM pickup_points
        WHERE route_id = ?
        ORDER BY sequence ASC
    ");
    $stmt->execute([$route_id]);
    return $stmt->fetchAll();
}

// Create notification
function createNotification($pdo, $title, $message, $type = 'info', $bus_id = null, $schedule_id = null) {
    $stmt = $pdo->prepare("
        INSERT INTO notifications (title, message, type, bus_id, schedule_id, created_at)
        VALUES (?, ?, ?, ?, ?, NOW())
    ");
    return $stmt->execute([$title, $message, $type, $bus_id, $schedule_id]);
}

// Format time for display
function formatTime($time) {
    return date('H:i', strtotime($time));
}

// Format date for display
function formatDate($date) {
    return date('M d, Y', strtotime($date));
}

// Get bus status badge color
function getBusStatusColor($status) {
    switch($status) {
        case 'active':
            return '#28a745';
        case 'inactive':
            return '#6c757d';
        case 'maintenance':
            return '#ffc107';
        default:
            return '#6c757d';
    }
}

// Get bus status text
function getBusStatusText($status) {
    switch($status) {
        case 'active':
            return 'Active';
        case 'inactive':
            return 'Inactive';
        case 'maintenance':
            return 'Maintenance';
        default:
            return 'Unknown';
    }
}

// Generate random coordinates for demo buses
function generateRandomCoordinates() {
    // Mbarara University area coordinates (approximate)
    $baseLat = -0.6165;
    $baseLng = 30.6465;
    
    $lat = $baseLat + (rand(-100, 100) / 1000);
    $lng = $baseLng + (rand(-100, 100) / 1000);
    
    return ['lat' => $lat, 'lng' => $lng];
}
?>
