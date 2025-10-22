<?php
$page_title = 'Contact Us';
require_once 'includes/config.php';
require_once 'includes/functions.php';

$name_err = $email_err = $subject_err = $message_err = '';
$name = $email = $subject = $message = '';
$success_msg = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate name
    if (empty(trim($_POST['name']))) {
        $name_err = 'Please enter your name.';
    } else {
        $name = sanitizeInput($_POST['name']);
        if (!validateName($name)) {
            $name_err = 'Name must contain only letters, spaces, and hyphens.';
        }
    }
    
    // Validate email
    if (empty(trim($_POST['email']))) {
        $email_err = 'Please enter your email.';
    } else {
        $email = sanitizeInput($_POST['email']);
        if (!validateEmail($email)) {
            $email_err = 'Invalid email format.';
        }
    }
    
    // Validate subject
    if (empty(trim($_POST['subject']))) {
        $subject_err = 'Please enter a subject.';
    } else {
        $subject = sanitizeInput($_POST['subject']);
    }
    
    // Validate message
    if (empty(trim($_POST['message']))) {
        $message_err = 'Please enter your message.';
    } else {
        $message = sanitizeInput($_POST['message']);
    }
    
    // Check for errors before processing
    if (empty($name_err) && empty($email_err) && empty($subject_err) && empty($message_err)) {
        $stmt = $pdo->prepare("INSERT INTO contact_messages (name, email, subject, message, created_at) VALUES (?, ?, ?, ?, NOW())");
        
        if ($stmt->execute([$name, $email, $subject, $message])) {
            $success_msg = 'Your message has been sent successfully. We will get back to you soon!';
            $name = $email = $subject = $message = '';
        } else {
            $name_err = 'An error occurred while sending your message. Please try again.';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <div class="row mb-5">
        <div class="col-md-12 text-center">
            <h1 class="fw-bold mb-2">
                <i class="fas fa-envelope me-2"></i>Contact Us
            </h1>
            <p class="lead text-muted">Have questions or feedback? We'd love to hear from you!</p>
        </div>
    </div>
    
    <div class="row">
        <!-- Contact Form -->
        <div class="col-md-8 mb-4">
            <div class="card shadow-lg">
                <div class="card-header">
                    <h5 class="mb-0">Send us a Message</h5>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($success_msg)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <?php echo $success_msg; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($name_err) || !empty($email_err) || !empty($subject_err) || !empty($message_err)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?php 
                            $errors = array_filter([$name_err, $email_err, $subject_err, $message_err]);
                            echo implode('<br>', $errors);
                            ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="">
                        <div class="mb-3">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control <?php echo !empty($name_err) ? 'is-invalid' : ''; ?>" 
                                   id="name" name="name" value="<?php echo htmlspecialchars($name); ?>" required>
                            <?php if (!empty($name_err)): ?>
                                <div class="invalid-feedback"><?php echo $name_err; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control <?php echo !empty($email_err) ? 'is-invalid' : ''; ?>" 
                                   id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                            <?php if (!empty($email_err)): ?>
                                <div class="invalid-feedback"><?php echo $email_err; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-3">
                            <label for="subject" class="form-label">Subject</label>
                            <input type="text" class="form-control <?php echo !empty($subject_err) ? 'is-invalid' : ''; ?>" 
                                   id="subject" name="subject" value="<?php echo htmlspecialchars($subject); ?>" required>
                            <?php if (!empty($subject_err)): ?>
                                <div class="invalid-feedback"><?php echo $subject_err; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea class="form-control <?php echo !empty($message_err) ? 'is-invalid' : ''; ?>" 
                                      id="message" name="message" rows="5" required><?php echo htmlspecialchars($message); ?></textarea>
                            <?php if (!empty($message_err)): ?>
                                <div class="invalid-feedback"><?php echo $message_err; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-paper-plane me-2"></i>Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Contact Information -->
        <div class="col-md-4 mb-4">
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-phone me-2"></i>Phone
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">+256 485 432 000</p>
                    <small class="text-muted">Monday - Friday, 8:00 AM - 5:00 PM</small>
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-envelope me-2"></i>Email
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-0"><a href="mailto:info@must.ac.ug" class="text-decoration-none">info@must.ac.ug</a></p>
                    <p class="mb-0"><a href="mailto:transport@must.ac.ug" class="text-decoration-none">transport@must.ac.ug</a></p>
                </div>
            </div>
            
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-map-marker-alt me-2"></i>Location
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">Mbarara University of Science and Technology</p>
                    <p class="mb-0">Mbarara, Uganda</p>
                    <small class="text-muted">East Africa</small>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-clock me-2"></i>Office Hours
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-1"><strong>Monday - Friday:</strong> 8:00 AM - 5:00 PM</p>
                    <p class="mb-1"><strong>Saturday:</strong> 9:00 AM - 1:00 PM</p>
                    <p class="mb-0"><strong>Sunday:</strong> Closed</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
