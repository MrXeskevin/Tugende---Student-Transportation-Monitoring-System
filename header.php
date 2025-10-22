<?php
if (!defined('SITE_NAME')) {
    require_once __DIR__ . '/config.php';
}

// Check login status
$is_logged_in = isset($_SESSION['user_id']);
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - ' . SITE_NAME : SITE_NAME; ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="<?php echo SITE_URL; ?>assets/styles.css" rel="stylesheet">
    <?php if (isset($additional_css)) echo $additional_css; ?>
</head>
<body>
    <nav class="navbar navbar-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="<?php echo SITE_URL; ?>">
                <i class="fas fa-bus me-2"></i>Campus Connect
            </a>
            <button class="navbar-toggler" type="button" onclick="toggleMenu()">
                <i class="fas fa-bars"></i>
            </button>
            <div class="navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <?php if ($is_logged_in): ?>
                        <?php if ($is_admin): ?>
                            <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>admin/dashboard.php">Admin Panel</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>dashboard.php">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>map.php">Live Map</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>schedules.php">Schedules</a></li>
                            <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>notifications.php">Notifications</a></li>
                        <?php endif; ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>about.php">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>contact.php">Contact</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>faqs.php">FAQs</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>help.php">Help</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#">
                                <i class="fas fa-user-circle me-1"></i><?php echo htmlspecialchars($_SESSION['name'] ?? 'User'); ?>
                            </a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>profile.php">My Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo SITE_URL; ?>logout.php">Logout</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>about.php">About</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>contact.php">Contact</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>faqs.php">FAQs</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>help.php">Help</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>login.php">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="<?php echo SITE_URL; ?>signup.php">Sign Up</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    <script>
    function toggleMenu() {
        var nav = document.getElementById('navbarNav');
        nav.classList.toggle('show');
    }
    </script>
    <main>
