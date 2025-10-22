<?php
$page_title = 'Manage Schedules';
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireAdmin();

$schedules = getAllSchedules($pdo);
$buses = getAllBuses($pdo);
$routes = getAllRoutes($pdo);
$success_msg = $error_msg = '';

// Add/Edit Schedule
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $bus_id = intval($_POST['bus_id'] ?? 0);
    $route_id = intval($_POST['route_id'] ?? 0);
    $departure_time = sanitizeInput($_POST['departure_time'] ?? '');
    $arrival_time = sanitizeInput($_POST['arrival_time'] ?? '');
    $recurring = sanitizeInput($_POST['recurring'] ?? 'daily');
    $status = sanitizeInput($_POST['status'] ?? 'scheduled');
    
    if ($action === 'add') {
        $stmt = $pdo->prepare("INSERT INTO schedules (bus_id, route_id, departure_time, arrival_time, recurring, status) VALUES (?, ?, ?, ?, ?, ?)");
        if ($stmt->execute([$bus_id, $route_id, $departure_time, $arrival_time, $recurring, $status])) {
            $success_msg = 'Schedule added successfully!';
            $schedules = getAllSchedules($pdo);
        } else {
            $error_msg = 'Error adding schedule. Please try again.';
        }
    } elseif ($action === 'edit') {
        $schedule_id = intval($_POST['schedule_id']);
        $stmt = $pdo->prepare("UPDATE schedules SET bus_id = ?, route_id = ?, departure_time = ?, arrival_time = ?, recurring = ?, status = ? WHERE schedule_id = ?");
        if ($stmt->execute([$bus_id, $route_id, $departure_time, $arrival_time, $recurring, $status, $schedule_id])) {
            $success_msg = 'Schedule updated successfully!';
            $schedules = getAllSchedules($pdo);
        } else {
            $error_msg = 'Error updating schedule. Please try again.';
        }
    } elseif ($action === 'delete') {
        $schedule_id = intval($_POST['schedule_id']);
        $stmt = $pdo->prepare("DELETE FROM schedules WHERE schedule_id = ?");
        if ($stmt->execute([$schedule_id])) {
            $success_msg = 'Schedule deleted successfully!';
            $schedules = getAllSchedules($pdo);
        } else {
            $error_msg = 'Error deleting schedule. Please try again.';
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold mb-2">
                <i class="fas fa-calendar me-2"></i>Manage Schedules
            </h1>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addScheduleModal">
                <i class="fas fa-plus me-2"></i>Add New Schedule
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
                                    <th>Bus</th>
                                    <th>Route</th>
                                    <th>Departure</th>
                                    <th>Arrival</th>
                                    <th>Recurring</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($schedules as $schedule): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($schedule['bus_name']); ?></td>
                                        <td><?php echo htmlspecialchars($schedule['route_name']); ?></td>
                                        <td><?php echo formatTime($schedule['departure_time']); ?></td>
                                        <td><?php echo formatTime($schedule['arrival_time']); ?></td>
                                        <td><span class="badge bg-info"><?php echo ucfirst($schedule['recurring']); ?></span></td>
                                        <td><span class="badge bg-secondary"><?php echo ucfirst($schedule['status']); ?></span></td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" 
                                                    data-bs-target="#editScheduleModal<?php echo $schedule['schedule_id']; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" 
                                                    data-bs-target="#deleteScheduleModal<?php echo $schedule['schedule_id']; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    
                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editScheduleModal<?php echo $schedule['schedule_id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Schedule</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="action" value="edit">
                                                        <input type="hidden" name="schedule_id" value="<?php echo $schedule['schedule_id']; ?>">
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Bus</label>
                                                            <select class="form-select" name="bus_id" required>
                                                                <?php foreach ($buses as $bus): ?>
                                                                    <option value="<?php echo $bus['bus_id']; ?>" 
                                                                            <?php echo $bus['bus_id'] == $schedule['bus_id'] ? 'selected' : ''; ?>>
                                                                        <?php echo htmlspecialchars($bus['bus_name']); ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Route</label>
                                                            <select class="form-select" name="route_id" required>
                                                                <?php foreach ($routes as $route): ?>
                                                                    <option value="<?php echo $route['route_id']; ?>" 
                                                                            <?php echo $route['route_id'] == $schedule['route_id'] ? 'selected' : ''; ?>>
                                                                        <?php echo htmlspecialchars($route['route_name']); ?>
                                                                    </option>
                                                                <?php endforeach; ?>
                                                            </select>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Departure Time</label>
                                                            <input type="time" class="form-control" name="departure_time" 
                                                                   value="<?php echo $schedule['departure_time']; ?>" required>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Arrival Time</label>
                                                            <input type="time" class="form-control" name="arrival_time" 
                                                                   value="<?php echo $schedule['arrival_time']; ?>" required>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Recurring</label>
                                                            <select class="form-select" name="recurring" required>
                                                                <option value="daily" <?php echo $schedule['recurring'] === 'daily' ? 'selected' : ''; ?>>Daily</option>
                                                                <option value="weekdays" <?php echo $schedule['recurring'] === 'weekdays' ? 'selected' : ''; ?>>Weekdays</option>
                                                                <option value="weekends" <?php echo $schedule['recurring'] === 'weekends' ? 'selected' : ''; ?>>Weekends</option>
                                                                <option value="custom" <?php echo $schedule['recurring'] === 'custom' ? 'selected' : ''; ?>>Custom</option>
                                                            </select>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Status</label>
                                                            <select class="form-select" name="status" required>
                                                                <option value="scheduled" <?php echo $schedule['status'] === 'scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                                                                <option value="in_progress" <?php echo $schedule['status'] === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                                                <option value="completed" <?php echo $schedule['status'] === 'completed' ? 'selected' : ''; ?>>Completed</option>
                                                                <option value="cancelled" <?php echo $schedule['status'] === 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Update Schedule</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Delete Modal -->
                                    <div class="modal fade" id="deleteScheduleModal<?php echo $schedule['schedule_id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Delete Schedule</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="schedule_id" value="<?php echo $schedule['schedule_id']; ?>">
                                                        <p>Are you sure you want to delete this schedule?</p>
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

<!-- Add Schedule Modal -->
<div class="modal fade" id="addScheduleModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Schedule</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label class="form-label">Bus</label>
                        <select class="form-select" name="bus_id" required>
                            <option value="">Select a bus</option>
                            <?php foreach ($buses as $bus): ?>
                                <option value="<?php echo $bus['bus_id']; ?>">
                                    <?php echo htmlspecialchars($bus['bus_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Route</label>
                        <select class="form-select" name="route_id" required>
                            <option value="">Select a route</option>
                            <?php foreach ($routes as $route): ?>
                                <option value="<?php echo $route['route_id']; ?>">
                                    <?php echo htmlspecialchars($route['route_name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Departure Time</label>
                        <input type="time" class="form-control" name="departure_time" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Arrival Time</label>
                        <input type="time" class="form-control" name="arrival_time" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Recurring</label>
                        <select class="form-select" name="recurring" required>
                            <option value="daily">Daily</option>
                            <option value="weekdays">Weekdays</option>
                            <option value="weekends">Weekends</option>
                            <option value="custom">Custom</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="scheduled">Scheduled</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Schedule</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
