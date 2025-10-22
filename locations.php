<?php
/**
 * Tugende! - Live Bus Locations API
 * Returns current bus positions in JSON format for map display
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'campus_connect');

try {
    $pdo = new PDO("mysql:host=" . DB_SERVER . ";dbname=" . DB_NAME, DB_USERNAME, DB_PASSWORD);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Get current bus locations
    $stmt = $pdo->prepare("
        SELECT 
            blh.id,
            blh.bus_id,
            b.bus_name,
            b.plate_number,
            b.status,
            ST_Y(blh.location) as latitude,
            ST_X(blh.location) as longitude,
            blh.speed,
            blh.heading,
            blh.timestamp
        FROM bus_location_history blh
        JOIN buses b ON blh.bus_id = b.bus_id
        WHERE blh.timestamp = (
            SELECT MAX(timestamp) FROM bus_location_history WHERE bus_id = blh.bus_id
        )
        ORDER BY blh.bus_id ASC
    ");
    
    $stmt->execute();
    $locations = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format response
    $response = [
        'success' => true,
        'timestamp' => date('Y-m-d H:i:s'),
        'buses' => []
    ];
    
    foreach ($locations as $location) {
        $response['buses'][] = [
            'bus_id' => (int)$location['bus_id'],
            'bus_name' => $location['bus_name'],
            'plate_number' => $location['plate_number'],
            'status' => $location['status'],
            'latitude' => (float)$location['latitude'],
            'longitude' => (float)$location['longitude'],
            'speed' => $location['speed'] ? (float)$location['speed'] : 0,
            'heading' => $location['heading'] ? (int)$location['heading'] : 0,
            'last_updated' => $location['timestamp']
        ];
    }
    
    echo json_encode($response);
    
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'Database connection failed',
        'message' => $e->getMessage()
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => 'An error occurred',
        'message' => $e->getMessage()
    ]);
}
?>
