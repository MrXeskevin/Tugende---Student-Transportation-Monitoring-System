<?php
$page_title = 'Contact Messages';
require_once '../includes/config.php';
require_once '../includes/functions.php';

requireAdmin();

$stmt = $pdo->prepare("SELECT * FROM contact_messages ORDER BY created_at DESC");
$stmt->execute();
$messages = $stmt->fetchAll();

$success_msg = $error_msg = '';

// Update message status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $action = $_POST['action'];
    $message_id = intval($_POST['message_id']);
    
    if ($action === 'update_status') {
        $status = sanitizeInput($_POST['status']);
        $stmt = $pdo->prepare("UPDATE contact_messages SET status = ?, updated_at = NOW() WHERE message_id = ?");
        if ($stmt->execute([$status, $message_id])) {
            $success_msg = 'Message status updated!';
            $stmt = $pdo->prepare("SELECT * FROM contact_messages ORDER BY created_at DESC");
            $stmt->execute();
            $messages = $stmt->fetchAll();
        }
    } elseif ($action === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM contact_messages WHERE message_id = ?");
        if ($stmt->execute([$message_id])) {
            $success_msg = 'Message deleted!';
            $stmt = $pdo->prepare("SELECT * FROM contact_messages ORDER BY created_at DESC");
            $stmt->execute();
            $messages = $stmt->fetchAll();
        }
    }
}
?>
<?php include '../includes/header.php'; ?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-12">
            <h1 class="fw-bold mb-2">
                <i class="fas fa-envelope me-2"></i>Contact Messages
            </h1>
            <p class="text-muted">View and manage messages from students</p>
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
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Subject</th>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($messages as $msg): ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($msg['name']); ?></td>
                                        <td><?php echo htmlspecialchars($msg['email']); ?></td>
                                        <td><?php echo htmlspecialchars(substr($msg['subject'], 0, 30)); ?></td>
                                        <td><?php echo formatDate($msg['created_at']); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $msg['status'] === 'new' ? 'danger' : 
                                                     ($msg['status'] === 'in_progress' ? 'warning' : 'success');
                                            ?>">
                                                <?php echo ucfirst($msg['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" 
                                                    data-bs-target="#viewMessageModal<?php echo $msg['message_id']; ?>">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal" 
                                                    data-bs-target="#deleteMessageModal<?php echo $msg['message_id']; ?>">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </td>
                                    </tr>
                                    
                                    <!-- View Message Modal -->
                                    <div class="modal fade" id="viewMessageModal<?php echo $msg['message_id']; ?>" tabindex="-1">
                                        <div class="modal-dialog modal-lg">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title"><?php echo htmlspecialchars($msg['subject']); ?></h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                </div>
                                                <div class="modal-body">
                                                    <p><strong>From:</strong> <?php echo htmlspecialchars($msg['name']); ?> (<?php echo htmlspecialchars($msg['email']); ?>)</p>
                                                    <p><strong>Date:</strong> <?php echo formatDate($msg['created_at']); ?> <?php echo formatTime($msg['created_at']); ?></p>
                                                    <p><strong>Status:</strong> <?php echo ucfirst($msg['status']); ?></p>
                                                    <hr>
                                                    <p><?php echo nl2br(htmlspecialchars($msg['message'])); ?></p>
                                                </div>
                                                <div class="modal-footer">
                                                    <form method="POST" class="me-auto">
                                                        <input type="hidden" name="action" value="update_status">
                                                        <input type="hidden" name="message_id" value="<?php echo $msg['message_id']; ?>">
                                                        <select class="form-select form-select-sm d-inline-block w-auto" name="status">
                                                            <option value="new" <?php echo $msg['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                                                            <option value="in_progress" <?php echo $msg['status'] === 'in_progress' ? 'selected' : ''; ?>>In Progress</option>
                                                            <option value="resolved" <?php echo $msg['status'] === 'resolved' ? 'selected' : ''; ?>>Resolved</option>
                                                        </select>
                                                        <button type="submit" class="btn btn-sm btn-primary">Update</button>
                                                    </form>
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Delete Message Modal -->
                                    <div class="modal fade" id="deleteMessageModal<?php echo $msg['message_id']; ?>" tabindex="-1">
                                        <div class="modal-dialog">
                                            <div class="modal-content">
                                                <form method="POST">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Delete Message</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="message_id" value="<?php echo $msg['message_id']; ?>">
                                                        <p>Are you sure you want to delete this message?</p>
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

<?php include '../includes/footer.php'; ?>
