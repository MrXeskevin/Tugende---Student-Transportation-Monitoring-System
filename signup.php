<?php
$page_title = 'Sign Up';
require_once 'includes/config.php';
require_once 'includes/functions.php';

$name_err = $email_err = $student_id_err = $password_err = $confirm_password_err = '';
$name = $email = $student_id = $password = $confirm_password = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Validate name
    if (empty(trim($_POST['name']))) {
        $name_err = 'Please enter your name.';
    } else {
        $name = sanitizeInput($_POST['name']);
        if (!validateName($name)) {
            $name_err = 'Name must contain only letters, spaces, and hyphens (2-100 characters).';
        }
    }
    
    // Validate email
    if (empty(trim($_POST['email']))) {
        $email_err = 'Please enter your email.';
    } else {
        $email = sanitizeInput($_POST['email']);
        if (!validateEmail($email)) {
            $email_err = 'Invalid email format.';
        } else {
            // Check if email already exists
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $email_err = 'This email is already registered.';
            }
        }
    }
    
    // Validate student ID
    if (!empty(trim($_POST['student_id']))) {
        $student_id = sanitizeInput($_POST['student_id']);
        if (!validateStudentId($student_id)) {
            $student_id_err = 'Invalid student ID format.';
        } else {
            // Check if student ID already exists
            $stmt = $pdo->prepare("SELECT user_id FROM users WHERE student_id = ?");
            $stmt->execute([$student_id]);
            if ($stmt->fetch()) {
                $student_id_err = 'This student ID is already registered.';
            }
        }
    }
    
    // Validate password
    if (empty(trim($_POST['password']))) {
        $password_err = 'Please enter a password.';
    } else {
        $password = trim($_POST['password']);
        if (!validatePassword($password)) {
            $password_err = 'Password must be at least 6 characters with one uppercase letter and one number.';
        }
    }
    
    // Validate confirm password
    if (empty(trim($_POST['confirm_password']))) {
        $confirm_password_err = 'Please confirm your password.';
    } else {
        $confirm_password = trim($_POST['confirm_password']);
        if ($password !== $confirm_password) {
            $confirm_password_err = 'Passwords do not match.';
        }
    }
    
    // Check for errors before processing
    if (empty($name_err) && empty($email_err) && empty($student_id_err) && empty($password_err) && empty($confirm_password_err)) {
        $hashed_password = hashPassword($password);
        
        $stmt = $pdo->prepare("INSERT INTO users (name, email, student_id, password, role) VALUES (?, ?, ?, ?, 'student')");
        
        if ($stmt->execute([$name, $email, $student_id ?: null, $hashed_password])) {
            // Get the newly created user
            $user_id = $pdo->lastInsertId();
            $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
            
            // Start session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            
            // Redirect to dashboard
            header("Location: " . SITE_URL . "dashboard.php");
            exit();
        } else {
            $email_err = 'An error occurred during registration. Please try again.';
        }
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg">
                <div class="card-header text-center py-4">
                    <h2 class="mb-0">
                        <i class="fas fa-user-plus me-2"></i>Create Account
                    </h2>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($name_err) || !empty($email_err) || !empty($student_id_err) || !empty($password_err) || !empty($confirm_password_err)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?php 
                            $errors = array_filter([$name_err, $email_err, $student_id_err, $password_err, $confirm_password_err]);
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
                            <label for="student_id" class="form-label">Student ID (Optional)</label>
                            <input type="text" class="form-control <?php echo !empty($student_id_err) ? 'is-invalid' : ''; ?>" 
                                   id="student_id" name="student_id" value="<?php echo htmlspecialchars($student_id); ?>" 
                                   placeholder="e.g., STU20240001">
                            <?php if (!empty($student_id_err)): ?>
                                <div class="invalid-feedback"><?php echo $student_id_err; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control <?php echo !empty($password_err) ? 'is-invalid' : ''; ?>" 
                                   id="password" name="password" required>
                            <small class="text-muted d-block mt-1">
                                Minimum 6 characters, at least one uppercase letter and one number
                            </small>
                            <?php if (!empty($password_err)): ?>
                                <div class="invalid-feedback"><?php echo $password_err; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-3">
                            <label for="confirm_password" class="form-label">Confirm Password</label>
                            <input type="password" class="form-control <?php echo !empty($confirm_password_err) ? 'is-invalid' : ''; ?>" 
                                   id="confirm_password" name="confirm_password" required>
                            <?php if (!empty($confirm_password_err)): ?>
                                <div class="invalid-feedback"><?php echo $confirm_password_err; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold">
                            <i class="fas fa-user-plus me-2"></i>Create Account
                        </button>
                    </form>
                    
                    <hr class="my-4">
                    
                    <p class="text-center mb-0">
                        Already have an account? <a href="<?php echo SITE_URL; ?>login.php" class="text-primary fw-bold">Login here</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
