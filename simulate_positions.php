<?php
/**
 * Tugende! - Bus Position Simulator
 * Simulates live bus tracking for demonstration purposes
 * Run this to generate sample location data for the map
 */

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'campus_connect');

try {
    $pdo = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Define bus routes (latitude, longitude) for simulation
    $bus_routes = [
        1 => [ // Bus 1 - Morning route
            ['lat' => -0.6165, 'lng' => 30.6465, 'name' => 'Town Campus'],
            ['lat' => -0.6170, 'lng' => 30.6470, 'name' => 'Kipira'],
            ['lat' => -0.6175, 'lng' => 30.6475, 'name' => 'Mile 3'],
            ['lat' => -0.6180, 'lng' => 30.6480, 'name' => 'Mile 4'],
            ['lat' => -0.6185, 'lng' => 30.6485, 'name' => 'Kihumuro (Campus)'],
        ],
        2 => [ // Bus 2 - Morning route
            ['lat' => -0.6165, 'lng' => 30.6465, 'name' => 'Town Campus'],
            ['lat' => -0.6170, 'lng' => 30.6470, 'name' => 'Kipira'],
            ['lat' => -0.6175, 'lng' => 30.6475, 'name' => 'Mile 3'],
            ['lat' => -0.6180, 'lng' => 30.6480, 'name' => 'Mile 4'],
            ['lat' => -0.6185, 'lng' => 30.6485, 'name' => 'Kihumuro (Campus)'],
        ],
        3 => [ // Bus 3 - Evening route (reverse)
            ['lat' => -0.6185, 'lng' => 30.6485, 'name' => 'Kihumuro (Campus)'],
            ['lat' => -0.6180, 'lng' => 30.6480, 'name' => 'Mile 4'],
            ['lat' => -0.6175, 'lng' => 30.6475, 'name' => 'Mile 3'],
            ['lat' => -0.6170, 'lng' => 30.6470, 'name' => 'Kipira'],
            ['lat' => -0.6165, 'lng' => 30.6465, 'name' => 'Town Campus'],
        ],
        4 => [ // Bus 4 - Evening route (reverse)
            ['lat' => -0.6185, 'lng' => 30.6485, 'name' => 'Kihumuro (Campus)'],
            ['lat' => -0.6180, 'lng' => 30.6480, 'name' => 'Mile 4'],
            ['lat' => -0.6175, 'lng' => 30.6475, 'name' => 'Mile 3'],
            ['lat' => -0.6170, 'lng' => 30.6470, 'name' => 'Kipira'],
            ['lat' => -0.6165, 'lng' => 30.6465, 'name' => 'Town Campus'],
        ],
    ];
    
    // Generate simulated positions for buses 1-4
    $count = 0;
    foreach ($bus_routes as $bus_id => $route) {
        // Get a random point along the route
        $point = $route[array_rand($route)];
        
        // Add some random variation
        $lat = $point['lat'] + (rand(-10, 10) / 10000);
        $lng = $point['lng'] + (rand(-10, 10) / 10000);
        $speed = rand(20, 60); // km/h
        $heading = rand(0, 360); // degrees
        
        // Insert into database
        $stmt = $pdo->prepare("
            INSERT INTO bus_location_history (bus_id, location, speed, heading, timestamp)
            VALUES (?, POINT(?, ?), ?, ?, NOW())
        ");
        
        $stmt->execute([$bus_id, $lng, $lat, $speed, $heading]);
        $count++;
    }
    
    // Generate positions for remaining buses (5-12) - random locations around campus
    for ($bus_id = 5; $bus_id <= 12; $bus_id++) {
        $lat = -0.6175 + (rand(-50, 50) / 10000);
        $lng = 30.6475 + (rand(-50, 50) / 10000);
        $speed = rand(15, 50);
        $heading = rand(0, 360);
        
        $stmt = $pdo->prepare("
            INSERT INTO bus_location_history (bus_id, location, speed, heading, timestamp)
            VALUES (?, POINT(?, ?), ?, ?, NOW())
        ");
        
        $stmt->execute([$bus_id, $lng, $lat, $speed, $heading]);
        $count++;
    }
    
    // Return success response
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => "Successfully simulated positions for $count buses",
        'timestamp' => date('Y-m-d H:i:s'),
        'buses_updated' => $count
    ]);
    
} catch (PDOException $e) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database error',
        'message' => $e->getMessage()
    ]);
} catch (Exception $e) {
    header('Content-Type: application/json');
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'An error occurred',
        'message' => $e->getMessage()
    ]);
}
?>
