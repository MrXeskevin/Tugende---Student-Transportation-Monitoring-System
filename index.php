<?php
$page_title = 'Home';
require_once 'includes/config.php';

// Check login status
$is_logged_in = isset($_SESSION['user_id']);
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>
<?php include 'includes/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Campus Connect</h1>
        <p class="lead mb-4">Real-Time Student Transportation Monitoring System</p>
        <p class="mb-4">Track university buses, view schedules, and stay updated with live notifications</p>
        <div>
            <?php if ($is_logged_in): ?>
                <?php if ($is_admin): ?>
                    <a href="<?php echo SITE_URL; ?>admin/dashboard.php" class="btn btn-secondary btn-lg me-2">
                        <i class="fas fa-cog me-2"></i>Admin Panel
                    </a>
                <?php else: ?>
                    <a href="<?php echo SITE_URL; ?>dashboard.php" class="btn btn-secondary btn-lg me-2">
                        <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                    </a>
                    <a href="<?php echo SITE_URL; ?>map.php" class="btn btn-light btn-lg">
                        <i class="fas fa-map me-2"></i>Live Map
                    </a>
                <?php endif; ?>
            <?php else: ?>
                <a href="<?php echo SITE_URL; ?>login.php" class="btn btn-secondary btn-lg me-2">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </a>
                <a href="<?php echo SITE_URL; ?>signup.php" class="btn btn-light btn-lg">
                    <i class="fas fa-user-plus me-2"></i>Sign Up
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="text-center mb-5 fw-bold">Why Choose Campus Connect?</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-map-location-dot fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Real-Time Tracking</h5>
                        <p class="card-text">Track buses in real-time with live GPS updates and accurate arrival times</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-bell fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Instant Notifications</h5>
                        <p class="card-text">Receive alerts about bus arrivals, delays, and schedule changes instantly</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-calendar-check fa-3x text-primary mb-3"></i>
                        <h5 class="card-title">Schedule Management</h5>
                        <p class="card-text">View comprehensive bus schedules and plan your travel accordingly</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-bus"></i>
                    </div>
                    <div class="stat-number">12</div>
                    <div class="stat-label">Active Buses</div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-route"></i>
                    </div>
                    <div class="stat-number">8</div>
                    <div class="stat-label">Bus Routes</div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-map-pin"></i>
                    </div>
                    <div class="stat-number">24</div>
                    <div class="stat-label">Pickup Points</div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="stat-card">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-number">2500+</div>
                    <div class="stat-label">Active Users</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="mb-4 fw-bold">Ready to Get Started?</h2>
        <p class="lead mb-4">Join thousands of students using Campus Connect for hassle-free transportation</p>
        <?php if (!$is_logged_in): ?>
            <a href="<?php echo SITE_URL; ?>signup.php" class="btn btn-secondary btn-lg">
                <i class="fas fa-user-plus me-2"></i>Create Your Account
            </a>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
