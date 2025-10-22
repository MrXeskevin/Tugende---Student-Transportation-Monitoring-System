<?php
$page_title = 'Login - Tugende!';
require_once 'includes/config.php';
require_once 'includes/classes.php';

$email_err = $password_err = '';
$email = $password = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Initialize OOP classes
        $db = new Database($pdo);
        $user_obj = new User($db);
        
        // Sanitize inputs
        $email = $user_obj->sanitizeInput($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        
        // Validate inputs
        if (empty($email)) {
            $email_err = 'Please enter your email.';
        } elseif (!$user_obj->validateEmail($email)) {
            $email_err = 'Invalid email format.';
        }
        
        if (empty($password)) {
            $password_err = 'Please enter your password.';
        }
        
        // Attempt login if no validation errors
        if (empty($email_err) && empty($password_err)) {
            $user = $user_obj->login($email, $password);
            
            // Redirect to appropriate page
            if ($user['role'] === 'admin') {
                header("Location: " . SITE_URL . "admin/dashboard.php");
            } else {
                header("Location: " . SITE_URL . "dashboard.php");
            }
            exit();
        }
    } catch (Exception $e) {
        $email_err = $e->getMessage();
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
                        <i class="fas fa-sign-in-alt me-2"></i>Login
                    </h2>
                </div>
                <div class="card-body p-4">
                    <?php if (!empty($email_err) || !empty($password_err)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?php echo $email_err ?: $password_err; ?>
                            <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
                        </div>
                    <?php endif; ?>
                    
                    <form method="POST" action="" id="loginForm" onsubmit="return true;">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control <?php echo !empty($email_err) ? 'is-invalid' : ''; ?>" 
                                   id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
                            <?php if (!empty($email_err)): ?>
                                <div class="invalid-feedback"><?php echo $email_err; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control <?php echo !empty($password_err) ? 'is-invalid' : ''; ?>" 
                                   id="password" name="password" required>
                            <?php if (!empty($password_err)): ?>
                                <div class="invalid-feedback"><?php echo $password_err; ?></div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-bold" onclick="document.getElementById('loginForm').submit(); return false;">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                        <noscript>
                            <input type="submit" value="Login (No JavaScript)" class="btn btn-success w-100 mt-2">
                        </noscript>
                    </form>
                    
                    <hr class="my-4">
                    
                    <p class="text-center mb-0">
                        Don't have an account? <a href="<?php echo SITE_URL; ?>signup.php" class="text-primary fw-bold">Sign up here</a>
                    </p>
                </div>
            </div>
            
            <div class="alert alert-info mt-4" role="alert">
                <h5 class="alert-heading">Demo Credentials</h5>
                <p class="mb-0"><strong>Admin:</strong> admin@must.ac.ug / admin123</p>
                <p class="mb-0"><strong>Student:</strong> student@must.ac.ug / Student123</p>
            </div>
        </div>
    </div>
</div>

<script>
// Force form submission - bypass ALL JavaScript interference
window.addEventListener('load', function() {
    const loginForm = document.getElementById('loginForm');
    const loginButton = loginForm ? loginForm.querySelector('button[type="submit"]') : null;
    
    if (loginButton) {
        // Add direct click handler that forces submission
        loginButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();
            
            // Force submit
            loginForm.submit();
            return false;
        }, true);
        
        console.log('✅ Login form forced submission handler added');
    }
    
    // Also add form submit handler
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            console.log('Form submitting...');
            return true; // Allow submission
        }, true);
    }
});
</script>

<?php include 'includes/footer.php'; ?>
