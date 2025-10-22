<?php
$page_title = 'Manage Buses';
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireAdmin();

$buses = getAllBuses($pdo);
$success_msg = $error_msg = '';

// Add/Edit Bus
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $bus_name = sanitizeInput($_POST['bus_name'] ?? '');
    $plate_number = sanitizeInput($_POST['plate_number'] ?? '');
    $capacity = intval($_POST['capacity'] ?? 0);
    $status = sanitizeInput($_POST['status'] ?? 'active');
    
    if ($action === 'add') {
        $stmt = $pdo->prepare("INSERT INTO buses (bus_name, plate_number, capacity, status) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$bus_name, $plate_number, $capacity, $status])) {
            $success_msg = 'Bus added successfully!';
            $buses = getAllBuses($pdo);
        } else {
            $error_msg = 'Error adding bus. Please try again.';
        }
    } elseif ($action === 'edit') {
        $bus_id = intval($_POST['bus_id']);
        $stmt = $pdo->prepare("UPDATE buses SET bus_name = ?, plate_number = ?, capacity = ?, status = ? WHERE bus_id = ?");
        if ($stmt->execute([$bus_name, $plate_number, $capacity, $status, $bus_id])) {
            $success_msg = 'Bus updated successfully!';
            $buses = getAllBuses($pdo);
        } else {
            $error_msg = 'Error updating bus. Please try again.';
        }
    } elseif ($action === 'delete') {
        $bus_id = intval($_POST['bus_id']);
        $stmt = $pdo->prepare("DELETE FROM buses WHERE bus_id = ?");
        if ($stmt->execute([$bus_id])) {
            $success_msg = 'Bus deleted successfully!';
            $buses = getAllBuses($pdo);
        } else {
            $error_msg = 'Error deleting bus. Please try again.';
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="fw-bold mb-2">
                <i class="fas fa-bus me-2"></i>Manage Buses
            </h1>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addBusModal">
                <i class="fas fa-plus me-2"></i>Add New Bus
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
                                    <th>Bus Name</th>
                                    <th>Plate Number</th>
                                    <th>Capacity</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($buses as $bus): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($bus['bus_name']); ?></td>
                                        <td><?php echo htmlspecialchars($bus['plate_number']); ?></td>
                                        <td><?php echo $bus['capacity']; ?></td>
                                        <td>
                                            <span class="badge" style="background-color: <?php echo getBusStatusColor($bus['status']); ?>">
                                                <?php echo getBusStatusText($bus['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" 
                                                    data-bs-target="#editBusModal<?php echo $bus['bus_id']; ?>">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" 
                                                    data-bs-target="#deleteBusModal<?php echo $bus['bus_id']; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    
                                    <!-- Edit Modal -->
                                    <div class="modal fade" id="editBusModal<?php echo $bus['bus_id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Edit Bus</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="action" value="edit">
                                                        <input type="hidden" name="bus_id" value="<?php echo $bus['bus_id']; ?>">
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Bus Name</label>
                                                            <input type="text" class="form-control" name="bus_name" 
                                                                   value="<?php echo htmlspecialchars($bus['bus_name']); ?>" required>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Plate Number</label>
                                                            <input type="text" class="form-control" name="plate_number" 
                                                                   value="<?php echo htmlspecialchars($bus['plate_number']); ?>" required>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Capacity</label>
                                                            <input type="number" class="form-control" name="capacity" 
                                                                   value="<?php echo $bus['capacity']; ?>" required>
                                                        </div>
                                                        
                                                        <div class="mb-3">
                                                            <label class="form-label">Status</label>
                                                            <select class="form-select" name="status" required>
                                                                <option value="active" <?php echo $bus['status'] === 'active' ? 'selected' : ''; ?>>Active</option>
                                                                <option value="inactive" <?php echo $bus['status'] === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                                                                <option value="maintenance" <?php echo $bus['status'] === 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                        <button type="submit" class="btn btn-primary">Update Bus</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Delete Modal -->
                                    <div class="modal fade" id="deleteBusModal<?php echo $bus['bus_id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Delete Bus</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="bus_id" value="<?php echo $bus['bus_id']; ?>">
                                                        <p>Are you sure you want to delete <strong><?php echo htmlspecialchars($bus['bus_name']); ?></strong>?</p>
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

<!-- Add Bus Modal -->
<div class="modal fade" id="addBusModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Bus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label class="form-label">Bus Name</label>
                        <input type="text" class="form-control" name="bus_name" placeholder="e.g., Bus 1" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Plate Number</label>
                        <input type="text" class="form-control" name="plate_number" placeholder="e.g., UG 123 ABC" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Capacity</label>
                        <input type="number" class="form-control" name="capacity" placeholder="e.g., 50" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Add Bus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
