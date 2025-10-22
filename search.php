<?php
/**
 * Tugende! - Live Search API
 * Searches pickup points and routes with AJAX
 */

header('Content-Type: application/json');
require_once '../includes/config.php';
require_once '../includes/classes.php';

try {
    $query = $_GET['q'] ?? '';
    
    if (strlen($query) < 2) {
        echo json_encode([
            'success' => false,
            'message' => 'Query too short',
            'results' => []
        ]);
        exit;
    }
    
    // Initialize classes
    $db = new Database($pdo);
    $route_obj = new Route($db);
    $point_obj = new PickupPoint($db);
    
    // Search routes
    $routes = $route_obj->searchRoutes($query);
    
    // Search pickup points
    $points = $point_obj->searchPoints($query);
    
    // Format results
    $results = [];
    
    // Add routes
    foreach ($routes as $route) {
        $results[] = [
            'type' => 'route',
            'id' => $route['route_id'],
            'name' => $route['route_name'],
            'description' => $route['start_point'] . ' → ' . $route['end_point'],
            'icon' => 'fa-route'
        ];
    }
    
    // Add pickup points
    foreach ($points as $point) {
        $results[] = [
            'type' => 'pickup',
            'id' => $point['point_id'],
            'name' => $point['name'],
            'description' => $point['address'],
            'icon' => 'fa-map-pin'
        ];
    }
    
    echo json_encode([
        'success' => true,
        'query' => $query,
        'count' => count($results),
        'results' => $results
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'results' => []
    ]);
}
?>
