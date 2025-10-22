<?php
$page_title = 'Help Center';
require_once 'includes/config.php';
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-md-12 text-center">
            <h1 class="fw-bold mb-2">
                <i class="fas fa-life-ring me-2"></i>Help Center
            </h1>
            <p class="lead text-muted">Learn how to use Campus Connect effectively</p>
        </div>
    </div>
    
    <!-- Quick Links -->
    <div class="row mb-5">
        <div class="col-md-3 mb-3">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-user-plus fa-3x text-primary mb-3"></i>
                    <h5>Getting Started</h5>
                    <p class="small text-muted">Learn how to create your account</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-map fa-3x text-primary mb-3"></i>
                    <h5>Using the Map</h5>
                    <p class="small text-muted">Track buses in real-time</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-calendar fa-3x text-primary mb-3"></i>
                    <h5>View Schedules</h5>
                    <p class="small text-muted">Check bus times and routes</p>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card text-center h-100">
                <div class="card-body">
                    <i class="fas fa-bell fa-3x text-primary mb-3"></i>
                    <h5>Notifications</h5>
                    <p class="small text-muted">Stay updated with alerts</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Help Content -->
    <div class="row">
        <div class="col-md-12">
            
            <!-- Getting Started -->
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="mb-0"><i class="fas fa-rocket me-2"></i>Getting Started</h3>
                </div>
                <div class="card-body">
                    <h5 class="text-primary mb-3">Step 1: Create Your Account</h5>
                    <ol>
                        <li>Click the "Sign Up" button in the top navigation menu</li>
                        <li>Fill in your full name</li>
                        <li>Enter your university email address</li>
                        <li>Optionally add your student ID for verification</li>
                        <li>Create a strong password (minimum 6 characters with at least one uppercase letter and one number)</li>
                        <li>Confirm your password</li>
                        <li>Click "Create Account"</li>
                    </ol>
                    <p class="alert alert-info"><i class="fas fa-info-circle me-2"></i><strong>Tip:</strong> Use your university email address for easier verification and access to all features.</p>
                    
                    <h5 class="text-primary mb-3 mt-4">Step 2: Log In</h5>
                    <ol>
                        <li>Click the "Login" button in the navigation menu</li>
                        <li>Enter your registered email address</li>
                        <li>Enter your password</li>
                        <li>Optionally check "Remember me" for convenience</li>
                        <li>Click "Login"</li>
                    </ol>
                    
                    <h5 class="text-primary mb-3 mt-4">Step 3: Explore Your Dashboard</h5>
                    <p>After logging in, you'll be directed to your personal dashboard where you can:</p>
                    <ul>
                        <li>View statistics about active buses and routes</li>
                        <li>See recent notifications</li>
                        <li>Access upcoming bus schedules</li>
                        <li>Navigate to different features using the menu</li>
                    </ul>
                </div>
            </div>
            
            <!-- Using the Live Map -->
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="mb-0"><i class="fas fa-map-marked-alt me-2"></i>Using the Live Map</h3>
                </div>
                <div class="card-body">
                    <h5 class="text-primary mb-3">Accessing the Map</h5>
                    <p>Click on "Live Map" in the navigation menu to view the real-time bus tracking interface.</p>
                    
                    <h5 class="text-primary mb-3 mt-4">Understanding the Map</h5>
                    <ul>
                        <li><strong>Bus Markers:</strong> Each bus is represented by a marker on the map showing its current location</li>
                        <li><strong>Bus Information:</strong> Click on any bus marker to see details like bus name, plate number, and route</li>
                        <li><strong>Live Updates:</strong> Bus positions update automatically every few seconds</li>
                        <li><strong>Map Controls:</strong> Use the zoom buttons to zoom in/out and the pan feature to explore different areas</li>
                    </ul>
                    
                    <h5 class="text-primary mb-3 mt-4">Map Features</h5>
                    <ul>
                        <li><strong>Bus Status Colors:</strong> Different colors indicate whether a bus is active, inactive, or on schedule</li>
                        <li><strong>Route Lines:</strong> View the planned route for each bus</li>
                        <li><strong>Pickup Points:</strong> See all designated pickup and drop-off locations</li>
                    </ul>
                    
                    <p class="alert alert-warning"><i class="fas fa-exclamation-triangle me-2"></i><strong>Note:</strong> Make sure you have a stable internet connection for real-time updates.</p>
                </div>
            </div>
            
            <!-- Viewing Schedules -->
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="mb-0"><i class="fas fa-calendar-alt me-2"></i>Viewing Bus Schedules</h3>
                </div>
                <div class="card-body">
                    <h5 class="text-primary mb-3">Accessing Schedules</h5>
                    <p>Navigate to the "Schedules" page from the main menu to view all bus schedules.</p>
                    
                    <h5 class="text-primary mb-3 mt-4">Schedule Information</h5>
                    <p>For each scheduled trip, you can see:</p>
                    <ul>
                        <li><strong>Bus Name & Plate Number:</strong> Identify which bus is running</li>
                        <li><strong>Route Name:</strong> The route designation</li>
                        <li><strong>Start and End Points:</strong> Where the bus begins and ends</li>
                        <li><strong>Departure Time:</strong> When the bus leaves</li>
                        <li><strong>Arrival Time:</strong> Expected arrival time</li>
                        <li><strong>Status:</strong> Current trip status (Scheduled, In Progress, Completed, Delayed)</li>
                    </ul>
                    
                    <h5 class="text-primary mb-3 mt-4">Status Meanings</h5>
                    <ul>
                        <li><span class="badge bg-info">Scheduled</span> - Trip is planned but hasn't started yet</li>
                        <li><span class="badge bg-success">In Progress</span> - Bus is currently running this route</li>
                        <li><span class="badge bg-secondary">Completed</span> - Trip has been completed</li>
                        <li><span class="badge bg-danger">Delayed</span> - Trip is running behind schedule</li>
                    </ul>
                </div>
            </div>
            
            <!-- Notifications -->
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="mb-0"><i class="fas fa-bell me-2"></i>Managing Notifications</h3>
                </div>
                <div class="card-body">
                    <h5 class="text-primary mb-3">Types of Notifications</h5>
                    <ul>
                        <li><strong>Arrival Alerts:</strong> Get notified when a bus is approaching your pickup point</li>
                        <li><strong>Delay Notifications:</strong> Receive alerts about any delays or schedule changes</li>
                        <li><strong>Route Changes:</strong> Be informed of any route modifications</li>
                        <li><strong>Service Updates:</strong> Important announcements about the transportation service</li>
                    </ul>
                    
                    <h5 class="text-primary mb-3 mt-4">Viewing Notifications</h5>
                    <p>Click on "Notifications" in the navigation menu to view all your notifications. Recent notifications also appear on your dashboard.</p>
                    
                    <h5 class="text-primary mb-3 mt-4">Notification Badges</h5>
                    <ul>
                        <li><span class="badge bg-info">Info</span> - General information</li>
                        <li><span class="badge bg-success">Success</span> - Positive updates</li>
                        <li><span class="badge bg-warning">Warning</span> - Important notices</li>
                        <li><span class="badge bg-danger">Alert</span> - Urgent notifications</li>
                    </ul>
                </div>
            </div>
            
            <!-- Managing Your Profile -->
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="mb-0"><i class="fas fa-user-cog me-2"></i>Managing Your Profile</h3>
                </div>
                <div class="card-body">
                    <h5 class="text-primary mb-3">Accessing Your Profile</h5>
                    <p>Click on your name in the top right corner of the navigation menu, then select "My Profile" from the dropdown.</p>
                    
                    <h5 class="text-primary mb-3 mt-4">What You Can Update</h5>
                    <ul>
                        <li>Your full name</li>
                        <li>Contact information</li>
                        <li>Student ID (if not provided during registration)</li>
                    </ul>
                    
                    <h5 class="text-primary mb-3 mt-4">Logging Out</h5>
                    <p>To log out safely, click on your name in the navigation menu and select "Logout". Always log out when using a shared computer.</p>
                </div>
            </div>
            
            <!-- Troubleshooting -->
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="mb-0"><i class="fas fa-wrench me-2"></i>Troubleshooting Common Issues</h3>
                </div>
                <div class="card-body">
                    <h5 class="text-primary mb-3">Login Issues</h5>
                    <ul>
                        <li><strong>Forgot Password:</strong> Contact info@must.ac.ug for password reset assistance</li>
                        <li><strong>Account Not Found:</strong> Verify you're using the correct email address you registered with</li>
                        <li><strong>Can't Access on Mobile:</strong> Ensure you're connected to the same network (campus Wi-Fi)</li>
                    </ul>
                    
                    <h5 class="text-primary mb-3 mt-4">Map Not Loading</h5>
                    <ul>
                        <li>Check your internet connection</li>
                        <li>Refresh the page (F5 or Ctrl+R)</li>
                        <li>Clear your browser cache</li>
                        <li>Ensure JavaScript is enabled in your browser</li>
                    </ul>
                    
                    <h5 class="text-primary mb-3 mt-4">Bus Locations Not Updating</h5>
                    <ul>
                        <li>Refresh the page to get the latest data</li>
                        <li>Check if the bus is marked as "Active"</li>
                        <li>Verify your internet connection is stable</li>
                    </ul>
                    
                    <h5 class="text-primary mb-3 mt-4">Page Layout Issues</h5>
                    <ul>
                        <li>Update your browser to the latest version</li>
                        <li>Clear browser cache and cookies</li>
                        <li>Try accessing from a different browser</li>
                        <li>Disable browser extensions that might interfere</li>
                    </ul>
                </div>
            </div>
            
            <!-- Tips and Best Practices -->
            <div class="card mb-4">
                <div class="card-header">
                    <h3 class="mb-0"><i class="fas fa-lightbulb me-2"></i>Tips and Best Practices</h3>
                </div>
                <div class="card-body">
                    <ul>
                        <li><strong>Check Schedules in Advance:</strong> Review bus schedules the night before to plan your day</li>
                        <li><strong>Enable Notifications:</strong> Make sure your browser allows notifications from Campus Connect</li>
                        <li><strong>Bookmark the Site:</strong> Add Campus Connect to your browser bookmarks or mobile home screen for quick access</li>
                        <li><strong>Check Before Leaving:</strong> Always check the live map before heading to a bus stop</li>
                        <li><strong>Report Issues Promptly:</strong> If you notice any errors or problems, report them immediately</li>
                        <li><strong>Keep Your Password Secure:</strong> Don't share your login credentials with others</li>
                        <li><strong>Use a Good Internet Connection:</strong> For best real-time tracking, use a reliable Wi-Fi or data connection</li>
                    </ul>
                </div>
            </div>
            
            <!-- Need More Help? -->
            <div class="card bg-primary text-white">
                <div class="card-body text-center py-5">
                    <h3 class="mb-3"><i class="fas fa-question-circle me-2"></i>Need More Help?</h3>
                    <p class="lead mb-4">Can't find what you're looking for? We're here to assist you!</p>
                    <div>
                        <a href="<?php echo SITE_URL; ?>faqs.php" class="btn btn-light btn-lg me-2">
                            <i class="fas fa-question me-2"></i>View FAQs
                        </a>
                        <a href="<?php echo SITE_URL; ?>contact.php" class="btn btn-secondary btn-lg">
                            <i class="fas fa-envelope me-2"></i>Contact Support
                        </a>
                    </div>
                    
                    <div class="mt-4">
                        <p class="mb-2"><strong>Contact Information:</strong></p>
                        <p class="mb-1"><i class="fas fa-phone me-2"></i>+256 485 432 000</p>
                        <p class="mb-0"><i class="fas fa-envelope me-2"></i>info@must.ac.ug</p>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

