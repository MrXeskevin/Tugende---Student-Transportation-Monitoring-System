<?php
// Database Setup Script
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'campus_connect');

try {
    // Connect to MySQL without selecting database
    $pdo = new PDO("mysql:host=" . DB_SERVER, DB_USERNAME, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Create database
    $pdo->exec("CREATE DATABASE IF NOT EXISTS " . DB_NAME);
    
    // Select the database
    $pdo->exec("USE " . DB_NAME);
    
    // Create tables
    $sql = "
    -- Users table
    CREATE TABLE IF NOT EXISTS `users` (
      `user_id` int(11) NOT NULL AUTO_INCREMENT,
      `name` varchar(100) NOT NULL,
      `email` varchar(100) NOT NULL,
      `password` varchar(255) NOT NULL,
      `student_id` varchar(20) UNIQUE,
      `role` enum('student','admin') NOT NULL DEFAULT 'student',
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`user_id`),
      UNIQUE KEY `email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Buses table
    CREATE TABLE IF NOT EXISTS `buses` (
      `bus_id` int(11) NOT NULL AUTO_INCREMENT,
      `bus_name` varchar(50) NOT NULL,
      `plate_number` varchar(20) NOT NULL,
      `capacity` int(11) NOT NULL,
      `status` enum('active','inactive','maintenance') NOT NULL DEFAULT 'active',
      `current_location` point DEFAULT NULL,
      `last_updated` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (`bus_id`),
      UNIQUE KEY `plate_number` (`plate_number`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Routes table
    CREATE TABLE IF NOT EXISTS `routes` (
      `route_id` int(11) NOT NULL AUTO_INCREMENT,
      `route_name` varchar(100) NOT NULL,
      `start_point` varchar(100) NOT NULL,
      `end_point` varchar(100) NOT NULL,
      `waypoints` text,
      `distance` decimal(10,2) DEFAULT NULL,
      `estimated_time` int(11) DEFAULT NULL,
      PRIMARY KEY (`route_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Schedules table
    CREATE TABLE IF NOT EXISTS `schedules` (
      `schedule_id` int(11) NOT NULL AUTO_INCREMENT,
      `bus_id` int(11) NOT NULL,
      `route_id` int(11) NOT NULL,
      `driver_id` int(11) DEFAULT NULL,
      `departure_time` time NOT NULL,
      `arrival_time` time NOT NULL,
      `recurring` enum('daily','weekdays','weekends','custom') NOT NULL DEFAULT 'daily',
      `status` enum('scheduled','in_progress','completed','cancelled') NOT NULL DEFAULT 'scheduled',
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`schedule_id`),
      KEY `bus_id` (`bus_id`),
      KEY `route_id` (`route_id`),
      KEY `driver_id` (`driver_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Pickup points table
    CREATE TABLE IF NOT EXISTS `pickup_points` (
      `point_id` int(11) NOT NULL AUTO_INCREMENT,
      `route_id` int(11) NOT NULL,
      `name` varchar(100) NOT NULL,
      `address` varchar(255) NOT NULL,
      `location` point NOT NULL,
      `sequence` int(11) NOT NULL,
      `estimated_arrival` int(11) DEFAULT NULL,
      PRIMARY KEY (`point_id`),
      KEY `route_id` (`route_id`),
      SPATIAL KEY `location` (`location`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Notifications table
    CREATE TABLE IF NOT EXISTS `notifications` (
      `notification_id` int(11) NOT NULL AUTO_INCREMENT,
      `title` varchar(255) NOT NULL,
      `message` text NOT NULL,
      `type` enum('info','warning','alert','update') NOT NULL DEFAULT 'info',
      `schedule_id` int(11) DEFAULT NULL,
      `bus_id` int(11) DEFAULT NULL,
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      `expires_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`notification_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Contact messages
    CREATE TABLE IF NOT EXISTS `contact_messages` (
      `message_id` int(11) NOT NULL AUTO_INCREMENT,
      `name` varchar(100) NOT NULL,
      `email` varchar(100) NOT NULL,
      `subject` varchar(255) NOT NULL,
      `message` text NOT NULL,
      `status` enum('new','in_progress','resolved') NOT NULL DEFAULT 'new',
      `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
      PRIMARY KEY (`message_id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

    -- Bus location history
    CREATE TABLE IF NOT EXISTS `bus_location_history` (
      `id` int(11) NOT NULL AUTO_INCREMENT,
      `bus_id` int(11) NOT NULL,
      `location` point NOT NULL,
      `speed` decimal(10,2) DEFAULT NULL,
      `heading` int(11) DEFAULT NULL,
      `timestamp` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      KEY `bus_id` (`bus_id`),
      SPATIAL KEY `location` (`location`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ";
    
    $pdo->exec($sql);
    
    // Insert sample data
    // Admin user (password: admin123)
    $admin_password = password_hash('admin123', PASSWORD_BCRYPT);
    $pdo->exec("INSERT IGNORE INTO `users` (`name`, `email`, `password`, `role`) 
               VALUES ('Admin User', 'admin@must.ac.ug', '$admin_password', 'admin')");
    
    // Sample student (password: Student123)
    $student_password = password_hash('Student123', PASSWORD_BCRYPT);
    $pdo->exec("INSERT IGNORE INTO `users` (`name`, `email`, `password`, `student_id`, `role`) 
               VALUES ('John Doe', 'student@must.ac.ug', '$student_password', 'STU20240001', 'student')");
    
    // Sample buses
    $buses = [
        ['Bus 1', 'UG 123 ABC', 50, 'active'],
        ['Bus 2', 'UG 124 ABC', 45, 'active'],
        ['Bus 3', 'UG 125 ABC', 50, 'active'],
        ['Bus 4', 'UG 126 ABC', 40, 'inactive'],
        ['Bus 5', 'UG 127 ABC', 50, 'active'],
        ['Bus 6', 'UG 128 ABC', 45, 'maintenance'],
        ['Bus 7', 'UG 129 ABC', 50, 'active'],
        ['Bus 8', 'UG 130 ABC', 40, 'active'],
        ['Bus 9', 'UG 131 ABC', 50, 'active'],
        ['Bus 10', 'UG 132 ABC', 45, 'active'],
        ['Bus 11', 'UG 133 ABC', 50, 'active'],
        ['Bus 12', 'UG 134 ABC', 40, 'active'],
    ];
    
    foreach ($buses as $bus) {
        $pdo->exec("INSERT IGNORE INTO `buses` (`bus_name`, `plate_number`, `capacity`, `status`) 
                   VALUES ('{$bus[0]}', '{$bus[1]}', {$bus[2]}, '{$bus[3]}')");
    }
    
    // Sample routes - MUST Campus Routes
    $routes = [
        ['Morning/Evening Shift: Town Campus ↔ Kihumuro', 'Town Campus', 'Kihumuro (Campus)', 8.5, 25],
        ['Route 2: Campus to Kabale', 'Main Campus Gate', 'Kabale Town', 45.0, 90],
        ['Route 3: Campus to Masaka', 'Main Campus Gate', 'Masaka Town', 120.0, 180],
        ['Route 4: Campus to Fort Portal', 'Main Campus Gate', 'Fort Portal Town', 180.0, 240],
        ['Route 5: Campus to Kampala', 'Main Campus Gate', 'Kampala City', 280.0, 360],
        ['Route 6: Hostel to Library', 'Student Hostel', 'Main Library', 2.0, 5],
        ['Route 7: Campus to Hospital', 'Main Campus Gate', 'Mbarara Regional Hospital', 8.0, 20],
        ['Route 8: Campus to Market', 'Main Campus Gate', 'Mbarara Central Market', 3.5, 10],
    ];
    
    foreach ($routes as $route) {
        $pdo->exec("INSERT IGNORE INTO `routes` (`route_name`, `start_point`, `end_point`, `distance`, `estimated_time`) 
                   VALUES ('{$route[0]}', '{$route[1]}', '{$route[2]}', {$route[3]}, {$route[4]})");
    }
    
    // Get the main route ID for pickup points
    $main_route = $pdo->query("SELECT route_id FROM routes WHERE route_name LIKE '%Town Campus%' LIMIT 1")->fetch();
    $main_route_id = $main_route['route_id'];
    
    // Insert exact pickup points in order: Town Campus, Kipira, Mile 3, Mile 4, Kihumuro (Campus)
    $pickup_points = [
        ['Town Campus', 'Town Campus Main Stop', -0.6165, 30.6465, 1],
        ['Kipira', 'Kipira Junction', -0.6170, 30.6470, 2],
        ['Mile 3', 'Mile 3 Checkpoint', -0.6175, 30.6475, 3],
        ['Mile 4', 'Mile 4 Stop', -0.6180, 30.6480, 4],
        ['Kihumuro (Campus)', 'Kihumuro Campus Gate', -0.6185, 30.6485, 5],
    ];
    
    foreach ($pickup_points as $point) {
        $estimated = $point[4] * 5;
        $pdo->exec("INSERT IGNORE INTO `pickup_points` (`route_id`, `name`, `address`, `location`, `sequence`, `estimated_arrival`) 
                   VALUES ({$main_route_id}, '{$point[0]}', '{$point[1]}', POINT({$point[3]}, {$point[2]}), {$point[4]}, {$estimated})");
    }
    
    // Sample schedules - EXACT MUST Campus Shifts
    // Morning Shift 1: Town Campus → 7:15 AM, Kipira → 7:20 AM, Mile 3 → 7:30 AM, Mile 4 → 7:35 AM, Kihumuro → 7:40 AM
    // Morning Shift 2: Same route starting at 9:00 AM (9:15, 9:20, 9:30, 9:35, 9:40)
    // Evening Departure 4:00 PM: Kihumuro → 4:00 PM, Mile 4 → 4:05 PM, Mile 3 → 4:10 PM, Kipira → 4:20 PM, Town Campus → 4:25 PM
    // Evening Departure 5:00 PM: Same route starting at 5:00 PM (5:05, 5:10, 5:20, 5:25)
    
    $pdo->exec("INSERT IGNORE INTO `schedules` (`bus_id`, `route_id`, `departure_time`, `arrival_time`, `recurring`, `status`) 
               VALUES 
               (1, 1, '07:15:00', '07:40:00', 'daily', 'scheduled'),
               (2, 1, '09:00:00', '09:40:00', 'daily', 'scheduled'),
               (3, 1, '16:00:00', '16:25:00', 'daily', 'scheduled'),
               (4, 1, '17:00:00', '17:25:00', 'daily', 'scheduled'),
               (5, 2, '09:00:00', '10:30:00', 'weekdays', 'scheduled'),
               (6, 3, '10:00:00', '12:00:00', 'weekdays', 'scheduled'),
               (7, 4, '11:00:00', '15:00:00', 'weekdays', 'scheduled'),
               (8, 5, '12:00:00', '18:00:00', 'weekdays', 'scheduled'),
               (9, 6, '14:00:00', '14:05:00', 'daily', 'scheduled'),
               (10, 7, '15:00:00', '15:20:00', 'daily', 'scheduled')");
    
    // Sample notifications
    $pdo->exec("INSERT IGNORE INTO `notifications` (`title`, `message`, `type`, `bus_id`, `created_at`) 
               VALUES 
               ('Bus 1 Arriving', 'Bus 1 is arriving at your pickup point in 5 minutes', 'info', 1, NOW()),
               ('Schedule Update', 'Bus 2 departure delayed by 10 minutes', 'warning', 2, NOW()),
               ('Maintenance Alert', 'Bus 4 is under maintenance and will not operate today', 'alert', 4, NOW()),
               ('Route Change', 'Route 3 has been temporarily rerouted due to road works', 'warning', NULL, NOW()),
               ('Service Resumed', 'Bus 6 maintenance completed and back in service', 'update', 6, NOW())");
    
    echo "<div style='padding: 20px; font-family: Arial, sans-serif;'>";
    echo "<h2 style='color: #004AAD;'>Tugende! Database Setup</h2>";
    echo "<p style='color: green; font-size: 16px;'><strong>✓ Database setup completed successfully!</strong></p>";
    echo "<hr>";
    echo "<h3>Sample Credentials:</h3>";
    echo "<p><strong>Admin Login:</strong><br>Email: admin@must.ac.ug<br>Password: admin123</p>";
    echo "<p><strong>Student Login:</strong><br>Email: student@must.ac.ug<br>Password: Student123</p>";
    echo "<hr>";
    echo "<h3>Seeded Data:</h3>";
    echo "<ul>";
    echo "<li>5 Pickup Points: Town Campus, Kipira, Mile 3, Mile 4, Kihumuro (Campus)</li>";
    echo "<li>Morning Shift 1: 7:15 AM - 7:40 AM</li>";
    echo "<li>Morning Shift 2: 9:00 AM - 9:40 AM</li>";
    echo "<li>Evening Departure 1: 4:00 PM - 4:25 PM</li>";
    echo "<li>Evening Departure 2: 5:00 PM - 5:25 PM</li>";
    echo "<li>12 Active Buses</li>";
    echo "</ul>";
    echo "<hr>";
    echo "<p><a href='index.php' style='background-color: #004AAD; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Go to Homepage</a></p>";
    echo "</div>";
    
} catch(PDOException $e) {
    echo "<div style='padding: 20px; font-family: Arial, sans-serif;'>";
    echo "<h2 style='color: #dc3545;'>Database Setup Error</h2>";
    echo "<p style='color: #dc3545;'><strong>Error:</strong> " . $e->getMessage() . "</p>";
    echo "<p>Please ensure:</p>";
    echo "<ul>";
    echo "<li>MySQL server is running</li>";
    echo "<li>Database credentials are correct (root / empty password)</li>";
    echo "<li>You have permission to create databases</li>";
    echo "</ul>";
    echo "</div>";
}
?>
