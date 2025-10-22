<?php
$page_title = 'About Us';
require_once 'includes/config.php';
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-md-12 text-center">
            <h1 class="fw-bold mb-2">
                <i class="fas fa-info-circle me-2"></i>About Campus Connect
            </h1>
            <p class="lead text-muted">Revolutionizing student transportation at Mbarara University</p>
        </div>
    </div>
    
    <!-- Mission & Vision -->
    <div class="row mb-5">
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h3 class="mb-0"><i class="fas fa-bullseye me-2"></i>Our Mission</h3>
                </div>
                <div class="card-body">
                    <p class="mb-0">To provide a reliable, efficient, and user-friendly transportation monitoring system that ensures students at Mbarara University of Science and Technology have access to real-time bus tracking, schedule information, and instant notifications, making their daily commute safer and more predictable.</p>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card h-100">
                <div class="card-header">
                    <h3 class="mb-0"><i class="fas fa-eye me-2"></i>Our Vision</h3>
                </div>
                <div class="card-body">
                    <p class="mb-0">To become the leading campus transportation management system in East Africa, setting the standard for innovation, reliability, and student-centered service delivery in university transportation services.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- About the System -->
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0"><i class="fas fa-bus me-2"></i>About the System</h3>
                </div>
                <div class="card-body">
                    <p>Campus Connect is a comprehensive student transportation monitoring web system designed specifically for Mbarara University of Science and Technology (MUST). Our system addresses the common challenges students face when using campus transportation services.</p>
                    
                    <h5 class="mt-4 mb-3">The Problem We Solve</h5>
                    <p>Before Campus Connect, students faced several challenges:</p>
                    <ul>
                        <li><strong>Uncertainty:</strong> Not knowing when the next bus would arrive</li>
                        <li><strong>Wasted Time:</strong> Long waiting periods at bus stops without information</li>
                        <li><strong>Missed Buses:</strong> Missing buses due to lack of real-time updates</li>
                        <li><strong>Poor Communication:</strong> No system for receiving delay or cancellation notifications</li>
                        <li><strong>Schedule Confusion:</strong> Difficulty accessing up-to-date bus schedules</li>
                    </ul>
                    
                    <h5 class="mt-4 mb-3">Our Solution</h5>
                    <p>Campus Connect provides a modern, technology-driven solution that includes:</p>
                    <ul>
                        <li><strong>Real-Time GPS Tracking:</strong> See exactly where each bus is on an interactive map</li>
                        <li><strong>Live Schedule Updates:</strong> Access current departure and arrival times</li>
                        <li><strong>Instant Notifications:</strong> Receive alerts about delays, route changes, and arrivals</li>
                        <li><strong>Route Information:</strong> View detailed information about all available routes</li>
                        <li><strong>User-Friendly Interface:</strong> Easy-to-use platform accessible from any device</li>
                        <li><strong>Mobile Compatibility:</strong> Works seamlessly on smartphones and tablets</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Key Features -->
    <div class="row mb-5">
        <div class="col-md-12 mb-3">
            <h2 class="text-center fw-bold">Key Features</h2>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-map-marked-alt fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Live Bus Tracking</h5>
                    <p class="card-text">Track all campus buses in real-time with GPS-powered location updates on an interactive map.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-clock fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Schedule Management</h5>
                    <p class="card-text">View comprehensive bus schedules with departure times, routes, and estimated arrival times.</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-bell fa-3x text-primary mb-3"></i>
                    <h5 class="card-title">Smart Notifications</h5>
                    <p class="card-text">Get instant alerts about bus arrivals, delays, route changes, and service updates.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- About MUST -->
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0"><i class="fas fa-university me-2"></i>About Mbarara University of Science and Technology</h3>
                </div>
                <div class="card-body">
                    <p>Mbarara University of Science and Technology (MUST) is a public university in Uganda. The university is dedicated to providing quality education with a focus on science and technology.</p>
                    
                    <p><strong>Location:</strong> Mbarara, South-Western Uganda</p>
                    <p><strong>Motto:</strong> "Succeed We Must"</p>
                    
                    <p>MUST is committed to academic excellence and innovation, and Campus Connect is part of our commitment to using technology to improve student life on campus.</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Technology Stack -->
    <div class="row mb-5">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="mb-0"><i class="fas fa-code me-2"></i>Technology Stack</h3>
                </div>
                <div class="card-body">
                    <p>Campus Connect is built using modern web technologies to ensure reliability, security, and performance:</p>
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Backend</h5>
                            <ul>
                                <li>PHP 7.4+</li>
                                <li>MySQL Database</li>
                                <li>RESTful API Architecture</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <h5>Frontend</h5>
                            <ul>
                                <li>HTML5, CSS3, JavaScript</li>
                                <li>Google Maps API Integration</li>
                                <li>Responsive Design</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Contact CTA -->
    <div class="row">
        <div class="col-md-12">
            <div class="card bg-primary text-white">
                <div class="card-body text-center py-5">
                    <h3 class="mb-3">Have Questions?</h3>
                    <p class="lead mb-4">We're here to help! Reach out to us for any inquiries about Campus Connect.</p>
                    <a href="<?php echo SITE_URL; ?>contact.php" class="btn btn-secondary btn-lg">
                        <i class="fas fa-envelope me-2"></i>Contact Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

