<?php
/**
 * Tugende! - OOP PHP Classes
 * Object-Oriented classes for database operations and business logic
 */

/**
 * Database Class - Handles all database operations
 */
class Database {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    /**
     * Execute a prepared statement
     */
    public function execute($sql, $params = []) {
        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            return $stmt;
        } catch (PDOException $e) {
            throw new Exception("Database error: " . $e->getMessage());
        }
    }
    
    /**
     * Fetch a single row
     */
    public function fetchOne($sql, $params = []) {
        $stmt = $this->execute($sql, $params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    /**
     * Fetch all rows
     */
    public function fetchAll($sql, $params = []) {
        $stmt = $this->execute($sql, $params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    /**
     * Get last inserted ID
     */
    public function lastInsertId() {
        return $this->pdo->lastInsertId();
    }
}

/**
 * User Class - Handles user authentication and operations
 */
class User {
    private $db;
    
    public function __construct(Database $db) {
        $this->db = $db;
    }
    
    /**
     * Validate email format
     */
    public function validateEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }
    
    /**
     * Validate password (min 6 chars, 1 uppercase, 1 number)
     */
    public function validatePassword($password) {
        return preg_match('/^(?=.*[A-Z])(?=.*\d).{6,}$/', $password) === 1;
    }
    
    /**
     * Validate name (letters, spaces, hyphens)
     */
    public function validateName($name) {
        return preg_match('/^[a-zA-Z\s\-]{2,100}$/', $name) === 1;
    }
    
    /**
     * Validate student ID
     */
    public function validateStudentId($id) {
        return preg_match('/^[A-Z0-9]{6,20}$/', $id) === 1;
    }
    
    /**
     * Hash password using bcrypt
     */
    public function hashPassword($password) {
        return password_hash($password, PASSWORD_BCRYPT);
    }
    
    /**
     * Verify password
     */
    public function verifyPassword($password, $hash) {
        return password_verify($password, $hash);
    }
    
    /**
     * Sanitize input
     */
    public function sanitizeInput($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    
    /**
     * Check if email exists
     */
    public function emailExists($email) {
        $result = $this->db->fetchOne(
            "SELECT user_id FROM users WHERE email = ?",
            [$email]
        );
        return $result !== null;
    }
    
    /**
     * Check if student ID exists
     */
    public function studentIdExists($student_id) {
        $result = $this->db->fetchOne(
            "SELECT user_id FROM users WHERE student_id = ?",
            [$student_id]
        );
        return $result !== null;
    }
    
    /**
     * Register a new user
     */
    public function register($name, $email, $password, $student_id = null, $role = 'student') {
        // Validate inputs
        if (!$this->validateName($name)) {
            throw new Exception("Invalid name format");
        }
        if (!$this->validateEmail($email)) {
            throw new Exception("Invalid email format");
        }
        if (!$this->validatePassword($password)) {
            throw new Exception("Password must be at least 6 characters with 1 uppercase letter and 1 number");
        }
        if ($this->emailExists($email)) {
            throw new Exception("Email already registered");
        }
        if ($student_id && $this->studentIdExists($student_id)) {
            throw new Exception("Student ID already registered");
        }
        
        // Hash password and insert
        $hashed_password = $this->hashPassword($password);
        $this->db->execute(
            "INSERT INTO users (name, email, password, student_id, role) VALUES (?, ?, ?, ?, ?)",
            [$name, $email, $hashed_password, $student_id, $role]
        );
        
        return $this->db->lastInsertId();
    }
    
    /**
     * Login user
     */
    public function login($email, $password) {
        if (!$this->validateEmail($email)) {
            throw new Exception("Invalid email format");
        }
        
        $user = $this->db->fetchOne(
            "SELECT user_id, name, email, password, role FROM users WHERE email = ?",
            [$email]
        );
        
        if (!$user) {
            throw new Exception("Invalid email or password");
        }
        
        if (!$this->verifyPassword($password, $user['password'])) {
            throw new Exception("Invalid email or password");
        }
        
        // Regenerate session ID for security
        session_regenerate_id(true);
        
        // Set session variables
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
        
        return $user;
    }
    
    /**
     * Get user by ID
     */
    public function getUserById($user_id) {
        return $this->db->fetchOne(
            "SELECT * FROM users WHERE user_id = ?",
            [$user_id]
        );
    }
    
    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }
    
    /**
     * Check if user is admin
     */
    public static function isAdmin() {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }
    
    /**
     * Logout user
     */
    public static function logout() {
        session_destroy();
        header("Location: " . SITE_URL . "index.php");
        exit();
    }
}

/**
 * Bus Class - Handles bus operations
 */
class Bus {
    private $db;
    
    public function __construct(Database $db) {
        $this->db = $db;
    }
    
    /**
     * Get all buses
     */
    public function getAllBuses() {
        return $this->db->fetchAll(
            "SELECT * FROM buses ORDER BY bus_name ASC"
        );
    }
    
    /**
     * Get bus by ID
     */
    public function getBusById($bus_id) {
        return $this->db->fetchOne(
            "SELECT * FROM buses WHERE bus_id = ?",
            [$bus_id]
        );
    }
    
    /**
     * Get active buses
     */
    public function getActiveBuses() {
        return $this->db->fetchAll(
            "SELECT * FROM buses WHERE status = 'active' ORDER BY bus_name ASC"
        );
    }
    
    /**
     * Update bus location
     */
    public function updateLocation($bus_id, $latitude, $longitude) {
        return $this->db->execute(
            "UPDATE buses SET current_location = POINT(?, ?), last_updated = NOW() WHERE bus_id = ?",
            [$longitude, $latitude, $bus_id]
        );
    }
}

/**
 * Route Class - Handles route operations
 */
class Route {
    private $db;
    
    public function __construct(Database $db) {
        $this->db = $db;
    }
    
    /**
     * Get all routes
     */
    public function getAllRoutes() {
        return $this->db->fetchAll(
            "SELECT * FROM routes ORDER BY route_name ASC"
        );
    }
    
    /**
     * Get route by ID
     */
    public function getRouteById($route_id) {
        return $this->db->fetchOne(
            "SELECT * FROM routes WHERE route_id = ?",
            [$route_id]
        );
    }
    
    /**
     * Search routes by name
     */
    public function searchRoutes($query) {
        return $this->db->fetchAll(
            "SELECT * FROM routes WHERE route_name LIKE ? OR start_point LIKE ? OR end_point LIKE ? ORDER BY route_name ASC",
            ["%$query%", "%$query%", "%$query%"]
        );
    }
}

/**
 * PickupPoint Class - Handles pickup point operations
 */
class PickupPoint {
    private $db;
    
    public function __construct(Database $db) {
        $this->db = $db;
    }
    
    /**
     * Get all pickup points
     */
    public function getAllPickupPoints() {
        return $this->db->fetchAll(
            "SELECT * FROM pickup_points ORDER BY sequence ASC"
        );
    }
    
    /**
     * Get pickup points for a route
     */
    public function getPointsByRoute($route_id) {
        return $this->db->fetchAll(
            "SELECT * FROM pickup_points WHERE route_id = ? ORDER BY sequence ASC",
            [$route_id]
        );
    }
    
    /**
     * Search pickup points by name
     */
    public function searchPoints($query) {
        return $this->db->fetchAll(
            "SELECT * FROM pickup_points WHERE name LIKE ? ORDER BY name ASC",
            ["%$query%"]
        );
    }
    
    /**
     * Get pickup point by ID
     */
    public function getPointById($point_id) {
        return $this->db->fetchOne(
            "SELECT * FROM pickup_points WHERE point_id = ?",
            [$point_id]
        );
    }
}

/**
 * Schedule Class - Handles schedule operations
 */
class Schedule {
    private $db;
    
    public function __construct(Database $db) {
        $this->db = $db;
    }
    
    /**
     * Get all schedules with bus and route info
     */
    public function getAllSchedules() {
        return $this->db->fetchAll(
            "SELECT s.*, b.bus_name, b.plate_number, r.route_name, r.start_point, r.end_point
             FROM schedules s
             JOIN buses b ON s.bus_id = b.bus_id
             JOIN routes r ON s.route_id = r.route_id
             ORDER BY s.departure_time ASC"
        );
    }
    
    /**
     * Get schedules for a route
     */
    public function getSchedulesByRoute($route_id) {
        return $this->db->fetchAll(
            "SELECT s.*, b.bus_name, b.plate_number
             FROM schedules s
             JOIN buses b ON s.bus_id = b.bus_id
             WHERE s.route_id = ?
             ORDER BY s.departure_time ASC",
            [$route_id]
        );
    }
    
    /**
     * Get schedule by ID
     */
    public function getScheduleById($schedule_id) {
        return $this->db->fetchOne(
            "SELECT s.*, b.bus_name, b.plate_number, r.route_name, r.start_point, r.end_point
             FROM schedules s
             JOIN buses b ON s.bus_id = b.bus_id
             JOIN routes r ON s.route_id = r.route_id
             WHERE s.schedule_id = ?",
            [$schedule_id]
        );
    }
}

/**
 * Notification Class - Handles notification operations
 */
class Notification {
    private $db;
    
    public function __construct(Database $db) {
        $this->db = $db;
    }
    
    /**
     * Get all notifications
     */
    public function getAllNotifications($limit = 10) {
        return $this->db->fetchAll(
            "SELECT * FROM notifications ORDER BY created_at DESC LIMIT ?",
            [$limit]
        );
    }
    
    /**
     * Create a notification
     */
    public function createNotification($title, $message, $type = 'info', $bus_id = null, $schedule_id = null) {
        return $this->db->execute(
            "INSERT INTO notifications (title, message, type, bus_id, schedule_id, created_at) 
             VALUES (?, ?, ?, ?, ?, NOW())",
            [$title, $message, $type, $bus_id, $schedule_id]
        );
    }
    
    /**
     * Get notification by ID
     */
    public function getNotificationById($notification_id) {
        return $this->db->fetchOne(
            "SELECT * FROM notifications WHERE notification_id = ?",
            [$notification_id]
        );
    }
}

/**
 * BusLocation Class - Handles bus location tracking
 */
class BusLocation {
    private $db;
    
    public function __construct(Database $db) {
        $this->db = $db;
    }
    
    /**
     * Get current locations of all buses
     */
    public function getCurrentLocations() {
        return $this->db->fetchAll(
            "SELECT bl.*, b.bus_name, b.plate_number 
             FROM bus_location_history bl
             JOIN buses b ON bl.bus_id = b.bus_id
             WHERE bl.timestamp = (
                SELECT MAX(timestamp) FROM bus_location_history WHERE bus_id = bl.bus_id
             )
             ORDER BY bl.bus_id ASC"
        );
    }
    
    /**
     * Get current location of a bus
     */
    public function getBusCurrentLocation($bus_id) {
        return $this->db->fetchOne(
            "SELECT * FROM bus_location_history 
             WHERE bus_id = ? 
             ORDER BY timestamp DESC 
             LIMIT 1",
            [$bus_id]
        );
    }
    
    /**
     * Update bus location
     */
    public function updateLocation($bus_id, $latitude, $longitude, $speed = null, $heading = null) {
        return $this->db->execute(
            "INSERT INTO bus_location_history (bus_id, location, speed, heading, timestamp) 
             VALUES (?, POINT(?, ?), ?, ?, NOW())",
            [$bus_id, $longitude, $latitude, $speed, $heading]
        );
    }
}
?>
