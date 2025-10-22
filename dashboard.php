<?php
$page_title = 'Admin Dashboard';
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireAdmin();

// Get statistics
$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM users WHERE role = 'student'");
$stmt->execute();
$total_students = $stmt->fetch()['count'];

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM buses");
$stmt->execute();
$total_buses = $stmt->fetch()['count'];

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM routes");
$stmt->execute();
$total_routes = $stmt->fetch()['count'];

$stmt = $pdo->prepare("SELECT COUNT(*) as count FROM contact_messages WHERE status = 'new'");
$stmt->execute();
$new_messages = $stmt->fetch()['count'];

$buses = getAllBuses($pdo);
$recent_messages = $pdo->prepare("SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5");
$recent_messages->execute();
$messages = $recent_messages->fetchAll();
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="fw-bold mb-2">
                <i class="fas fa-cog me-2"></i>Admin Dashboard
            </h1>
            <p class="text-muted">Manage buses, routes, schedules, and users</p>
        </div>
    </div>
    
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number"><?php echo $total_students; ?></div>
                <div class="stat-label">Total Students</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-bus"></i>
                </div>
                <div class="stat-number"><?php echo $total_buses; ?></div>
                <div class="stat-label">Total Buses</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-route"></i>
                </div>
                <div class="stat-number"><?php echo $total_routes; ?></div>
                <div class="stat-label">Total Routes</div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="stat-number"><?php echo $new_messages; ?></div>
                <div class="stat-label">New Messages</div>
            </div>
        </div>
    </div>
    
    <!-- Management Links -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2 mb-3">
                            <a href="users.php" class="btn btn-outline-primary w-100">
                                <i class="fas fa-users me-2"></i>Manage Users
                            </a>
                        </div>
                        <div class="col-md-2 mb-3">
                            <a href="buses.php" class="btn btn-outline-primary w-100">
                                <i class="fas fa-bus me-2"></i>Manage Buses
                            </a>
                        </div>
                        <div class="col-md-2 mb-3">
                            <a href="routes.php" class="btn btn-outline-primary w-100">
                                <i class="fas fa-route me-2"></i>Manage Routes
                            </a>
                        </div>
                        <div class="col-md-2 mb-3">
                            <a href="schedules.php" class="btn btn-outline-primary w-100">
                                <i class="fas fa-calendar me-2"></i>Manage Schedules
                            </a>
                        </div>
                        <div class="col-md-2 mb-3">
                            <a href="notifications.php" class="btn btn-outline-primary w-100">
                                <i class="fas fa-bell me-2"></i>Send Notifications
                            </a>
                        </div>
                        <div class="col-md-2 mb-3">
                            <a href="messages.php" class="btn btn-outline-primary w-100">
                                <i class="fas fa-envelope me-2"></i>View Messages
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row">
        <!-- Active Buses -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-bus me-2"></i>Active Buses
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Bus Name</th>
                                    <th>Plate</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($buses, 0, 5) as $bus): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($bus['bus_name']); ?></td>
                                        <td><?php echo htmlspecialchars($bus['plate_number']); ?></td>
                                        <td>
                                            <span class="badge" style="background-color: <?php echo getBusStatusColor($bus['status']); ?>">
                                                <?php echo getBusStatusText($bus['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <a href="buses.php" class="btn btn-primary btn-sm w-100">View All Buses</a>
                </div>
            </div>
        </div>
        
        <!-- Recent Messages -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-envelope me-2"></i>Recent Messages
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Subject</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($messages as $msg): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($msg['name']); ?></td>
                                        <td><?php echo htmlspecialchars(substr($msg['subject'], 0, 20)); ?>...</td>
                                        <td>
                                            <span class="badge bg-<?php echo $msg['status'] === 'new' ? 'danger' : ($msg['status'] === 'in_progress' ? 'warning' : 'success'); ?>">
                                                <?php echo ucfirst($msg['status']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <a href="messages.php" class="btn btn-primary btn-sm w-100">View All Messages</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
