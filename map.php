<?php
$page_title = 'Live Map';
require_once 'includes/config.php';
require_once 'includes/functions.php';

requireLogin();

$buses = getAllBuses($pdo);
$routes = getAllRoutes($pdo);

$additional_js = '<script>
document.addEventListener("DOMContentLoaded", function() {
    const map = initializeMap("map", { lat: -0.6165, lng: 30.6465 }, 14);
    
    // Add bus markers
    const buses = ' . json_encode($buses) . ';
    const busMarkers = {};
    
    buses.forEach(bus => {
        const coords = generateRandomCoordinates();
        const marker = addMarker(map, coords, bus.bus_name, "http://maps.google.com/mapfiles/ms/icons/blue-dot.png");
        busMarkers[bus.bus_id] = { marker: marker, coords: coords };
        
        const infoContent = `
            <div style="width: 250px;">
                <h6>${bus.bus_name}</h6>
                <p><strong>Plate:</strong> ${bus.plate_number}</p>
                <p><strong>Capacity:</strong> ${bus.capacity} seats</p>
                <p><strong>Status:</strong> <span class="badge" style="background-color: ${getBusStatusColor(bus.status)}">${getBusStatusText(bus.status)}</span></p>
                <p><strong>Location:</strong> ${coords.lat.toFixed(4)}, ${coords.lng.toFixed(4)}</p>
            </div>
        `;
        addInfoWindow(marker, infoContent);
    });
    
    // Simulate bus movement
    setInterval(() => {
        buses.forEach(bus => {
            if (busMarkers[bus.bus_id]) {
                const newCoords = generateRandomCoordinates();
                animateMarker(busMarkers[bus.bus_id].marker, newCoords, 2000);
                busMarkers[bus.bus_id].coords = newCoords;
            }
        });
    }, 5000);
    
    // Add pickup points
    const routes = ' . json_encode($routes) . ';
    routes.forEach(route => {
        // Add sample pickup points
        const pickupPoints = [
            { name: route.start_point, lat: -0.6165, lng: 30.6465 },
            { name: route.end_point, lat: -0.6200, lng: 30.6500 }
        ];
        
        pickupPoints.forEach(point => {
            const marker = addMarker(map, { lat: point.lat, lng: point.lng }, point.name, "http://maps.google.com/mapfiles/ms/icons/yellow-dot.png");
            const infoContent = `<div><h6>${point.name}</h6><p>Pickup Point</p></div>`;
            addInfoWindow(marker, infoContent);
        });
    });
});

function getBusStatusColor(status) {
    const colors = {
        "active": "#28a745",
        "inactive": "#6c757d",
        "maintenance": "#ffc107"
    };
    return colors[status] || "#6c757d";
}

function getBusStatusText(status) {
    const texts = {
        "active": "Active",
        "inactive": "Inactive",
        "maintenance": "Maintenance"
    };
    return texts[status] || "Unknown";
}
</script>';
?>
<?php include 'includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="fw-bold mb-2">
                <i class="fas fa-map me-2"></i>Live Bus Tracking
            </h1>
            <p class="text-muted">Real-time GPS tracking of all university buses</p>
        </div>
    </div>
    
    <div class="row">
        <!-- Map -->
        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-body p-0">
                    <div id="map"></div>
                </div>
            </div>
        </div>
        
        <!-- Sidebar -->
        <div class="col-md-4 mb-4">
            <!-- Active Buses -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-bus me-2"></i>Active Buses
                    </h5>
                </div>
                <div class="card-body" style="max-height: 400px; overflow-y: auto;">
                    <?php if (!empty($buses)): ?>
                        <?php foreach ($buses as $bus): ?>
                            <div class="bus-item" onclick="scrollToElement('bus-<?php echo $bus['bus_id']; ?>')">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <div class="bus-name"><?php echo htmlspecialchars($bus['bus_name']); ?></div>
                                        <div class="bus-info">
                                            <i class="fas fa-car me-1"></i><?php echo htmlspecialchars($bus['plate_number']); ?>
                                        </div>
                                    </div>
                                    <span class="badge" style="background-color: <?php echo getBusStatusColor($bus['status']); ?>">
                                        <?php echo getBusStatusText($bus['status']); ?>
                                    </span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No buses available</p>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Routes -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-route me-2"></i>Routes
                    </h5>
                </div>
                <div class="card-body" style="max-height: 300px; overflow-y: auto;">
                    <?php if (!empty($routes)): ?>
                        <?php foreach ($routes as $route): ?>
                            <div class="mb-3 pb-3 border-bottom">
                                <h6 class="mb-1"><?php echo htmlspecialchars($route['route_name']); ?></h6>
                                <small class="text-muted d-block">
                                    <i class="fas fa-map-pin me-1"></i><?php echo htmlspecialchars($route['start_point']); ?>
                                </small>
                                <small class="text-muted d-block">
                                    <i class="fas fa-map-pin me-1"></i><?php echo htmlspecialchars($route['end_point']); ?>
                                </small>
                                <?php if ($route['distance']): ?>
                                    <small class="text-muted d-block">
                                        <i class="fas fa-ruler me-1"></i><?php echo $route['distance']; ?> km
                                    </small>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No routes available</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Legend -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-info-circle me-2"></i>Map Legend
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <p>
                                <i class="fas fa-circle" style="color: #004AAD;"></i> 
                                <strong>Active Bus</strong> - Bus currently in service
                            </p>
                        </div>
                        <div class="col-md-4">
                            <p>
                                <i class="fas fa-circle" style="color: #FFD700;"></i> 
                                <strong>Pickup Point</strong> - Student boarding location
                            </p>
                        </div>
                        <div class="col-md-4">
                            <p>
                                <i class="fas fa-circle" style="color: #6c757d;"></i> 
                                <strong>Inactive Bus</strong> - Bus not in service
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
