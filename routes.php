<?php
$page_title = 'Manage Routes';
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireAdmin();

$routes = getAllRoutes($pdo);
$success_msg = $error_msg = '';

// Add/Edit Route
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $route_name = sanitizeInput($_POST['route_name'] ?? '');
    $start_point = sanitizeInput($_POST['start_point'] ?? '');
    $end_point = sanitizeInput($_POST['end_point'] ?? '');
    $distance = floatval($_POST['distance'] ?? 0);
    $estimated_time = intval($_POST['estimated_time'] ?? 0);
    
    if ($action === 'add') {
        $stmt = $pdo->prepare("INSERT INTO routes (route_name, start_point, end_point, distance, estimated_time) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$route_name, $start_point, $end_point, $distance, $estimated_time])) {
            $success_msg = 'Route added successfully!';
            $routes = getAllRoutes($pdo);
        } else {
            $error_msg = 'Error adding route. Please try again.';
        }
    } elseif ($action === 'edit') {
        $route_id = intval($_POST['route_id']);
        $stmt = $pdo->prepare("UPDATE routes SET route_name = ?, start_point = ?, end_point = ?, distance = ?, estimated_time = ? WHERE route_id = ?");
        if ($stmt->execute([$route_name, $start_point, $end_point, $distance, $estimated_time, $route_id])) {
            $success_msg = 'Route updated successfully!';
            $routes = getAllRoutes($pdo);
        } else {
            $error_msg = 'Error updating route. Please try again.';
        }
    } elseif ($action === 'delete') {
        $route_id = intval($_POST['route_id']);
        $stmt = $pdo->prepare("DELETE FROM routes WHERE route_id = ?");
        if ($stmt->execute([$route_id])) {
            $success_msg = 'Route deleted successfully!';
            $routes = getAllRoutes($pdo);
        } else {
            $error_msg = 'Error deleting route. Please try again.';
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold mb-2">
                <i class="fas fa-route me-2"></i>Manage Routes
            </h1>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addRouteModal">
                <i class="fas fa-plus me-2"></i>Add New Route
            </button>
        </div>
    </div>
    
    <?php if (!empty($success_msg)): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo $success_msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if (!empty($error_msg)): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo $error_msg; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Route Name</th>
                                    <th>Start Point</th>
                                    <th>End Point</th>
                                    <th>Distance (km)</th>
                                    <th>Est. Time (min)</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($routes as $route): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($route['route_name']); ?></td>
                                        <td><?php echo htmlspecialchars($route['start_point']); ?></td>
                                        <td><?php echo htmlspecialchars($route['end_point']); ?></td>
                                        <td><?php echo $route['distance'] ?? 'N/A'; ?></td>
                                        <td><?php echo $route['estimated_time'] ?? 'N/A'; ?></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" 
                                                    data-bs-target="#editRouteModal<?php echo $route['route_id']; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" 
                                                    data-bs-target="#deleteRouteModal<?php echo $route['route_id']; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    
                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editRouteModal<?php echo $route['route_id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Route</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="action" value="edit">
                                                        <input type="hidden" name="route_id" value="<?php echo $route['route_id']; ?>">
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Route Name</label>
                                                            <input type="text" class="form-control" name="route_name" 
                                                                   value="<?php echo htmlspecialchars($route['route_name']); ?>" required>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Start Point</label>
                                                            <input type="text" class="form-control" name="start_point" 
                                                                   value="<?php echo htmlspecialchars($route['start_point']); ?>" required>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">End Point</label>
                                                            <input type="text" class="form-control" name="end_point" 
                                                                   value="<?php echo htmlspecialchars($route['end_point']); ?>" required>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Distance (km)</label>
                                                            <input type="number" step="0.01" class="form-control" name="distance" 
                                                                   value="<?php echo $route['distance'] ?? ''; ?>">
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Estimated Time (minutes)</label>
                                                            <input type="number" class="form-control" name="estimated_time" 
                                                                   value="<?php echo $route['estimated_time'] ?? ''; ?>">
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Update Route</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Delete Modal -->
                                    <div class="modal fade" id="deleteRouteModal<?php echo $route['route_id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Delete Route</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="route_id" value="<?php echo $route['route_id']; ?>">
                                                        <p>Are you sure you want to delete <strong><?php echo htmlspecialchars($route['route_name']); ?></strong>?</p>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-danger">Delete</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Route Modal -->
<div class="modal fade" id="addRouteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Route</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label class="form-label">Route Name</label>
                        <input type="text" class="form-control" name="route_name" placeholder="e.g., Campus to Town" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Start Point</label>
                        <input type="text" class="form-control" name="start_point" placeholder="e.g., Main Campus Gate" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">End Point</label>
                        <input type="text" class="form-control" name="end_point" placeholder="e.g., Mbarara Town Center" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Distance (km)</label>
                        <input type="number" step="0.01" class="form-control" name="distance" placeholder="e.g., 5.5">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Estimated Time (minutes)</label>
                        <input type="number" class="form-control" name="estimated_time" placeholder="e.g., 15">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Route</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
