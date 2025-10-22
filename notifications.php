<?php
$page_title = 'Send Notifications';
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireAdmin();

$buses = getAllBuses($pdo);
$success_msg = $error_msg = '';

// Send notification
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] === 'send') {
    $title = sanitizeInput($_POST['title'] ?? '');
    $message = sanitizeInput($_POST['message'] ?? '');
    $type = sanitizeInput($_POST['type'] ?? 'info');
    $bus_id = !empty($_POST['bus_id']) ? intval($_POST['bus_id']) : null;
    
    if (!empty($title) && !empty($message)) {
        $stmt = $pdo->prepare("INSERT INTO notifications (title, message, type, bus_id, created_at) VALUES (?, ?, ?, ?, NOW())");
        if ($stmt->execute([$title, $message, $type, $bus_id])) {
            $success_msg = 'Notification sent successfully!';
        } else {
            $error_msg = 'Error sending notification. Please try again.';
        }
    } else {
        $error_msg = 'Please fill in all required fields.';
    }
}

$notifications = getNotifications($pdo, 20);
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="fw-bold mb-2">
                <i class="fas fa-bell me-2"></i>Send Notifications
            </h1>
            <p class="text-muted">Send alerts and updates to all students</p>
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
        <!-- Send Notification Form -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Create New Notification</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="send">
                        
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="title" placeholder="e.g., Bus 1 Arriving Soon" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea class="form-control" name="message" rows="4" placeholder="Enter notification message" required></textarea>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Type</label>
                            <select class="form-select" name="type" required>
                                <option value="info">Info</option>
                                <option value="success">Success</option>
                                <option value="warning">Warning</option>
                                <option value="alert">Alert</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Related Bus (Optional)</label>
                            <select class="form-select" name="bus_id">
                                <option value="">All Buses</option>
                                <?php foreach ($buses as $bus): ?>
                                    <option value="<?php echo $bus['bus_id']; ?>">
                                        <?php echo htmlspecialchars($bus['bus_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-paper-plane me-2"></i>Send Notification
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Recent Notifications -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Recent Notifications</h5>
                </div>
                <div class="card-body" style="max-height: 500px; overflow-y: auto;">
                    <?php if (!empty($notifications)): ?>
                        <?php foreach ($notifications as $notif): ?>
                            <div class="alert alert-<?php 
                                echo $notif['type'] === 'alert' ? 'danger' : 
                                     ($notif['type'] === 'warning' ? 'warning' : 
                                      ($notif['type'] === 'info' ? 'info' : 'success'));
                            ?> mb-2" role="alert">
                                <strong><?php echo htmlspecialchars($notif['title']); ?></strong>
                                <p class="mb-0 small"><?php echo htmlspecialchars($notif['message']); ?></p>
                                <small class="text-muted">
                                    <?php echo formatDate($notif['created_at']); ?> 
                                    <?php echo formatTime($notif['created_at']); ?>
                                </small>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted">No notifications sent yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
