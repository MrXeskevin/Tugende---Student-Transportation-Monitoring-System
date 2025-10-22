<?php
$page_title = 'FAQs';
require_once 'includes/config.php';
?>
<?php include 'includes/header.php'; ?>

<div class="container py-5">
    <!-- Page Header -->
    <div class="row mb-5">
        <div class="col-md-12 text-center">
            <h1 class="fw-bold mb-2">
                <i class="fas fa-question-circle me-2"></i>Frequently Asked Questions
            </h1>
            <p class="lead text-muted">Find answers to common questions about Campus Connect</p>
        </div>
    </div>
    
    <!-- FAQs Content -->
    <div class="row">
        <div class="col-md-8 offset-md-2">
            
            <!-- General Questions -->
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-info-circle me-2"></i>General Questions</h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>What is Campus Connect?</h5>
                        <p>Campus Connect is a real-time student transportation monitoring web system designed for Mbarara University of Science and Technology. It allows students to track buses, view schedules, and receive notifications about university transportation services.</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>Who can use Campus Connect?</h5>
                        <p>Campus Connect is available to all students, staff, and faculty members of Mbarara University of Science and Technology. You need to create an account using your university email address to access the system.</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>Is Campus Connect free to use?</h5>
                        <p>Yes! Campus Connect is completely free for all MUST students and staff. There are no subscription fees or hidden charges.</p>
                    </div>
                    
                    <div class="mb-0">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>What devices can I use to access Campus Connect?</h5>
                        <p>Campus Connect works on any device with a web browser, including smartphones, tablets, laptops, and desktop computers. The system is fully responsive and optimized for mobile devices.</p>
                    </div>
                </div>
            </div>
            
            <!-- Account & Registration -->
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-user-plus me-2"></i>Account & Registration</h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>How do I create an account?</h5>
                        <p>Click on the "Sign Up" button in the navigation menu, fill in your details including your name, email address, and student ID (optional), create a password, and submit the form. You'll be automatically logged in after registration.</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>What if I forget my password?</h5>
                        <p>Currently, you can contact the system administrator at info@must.ac.ug for password reset assistance. A self-service password reset feature will be added in future updates.</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>Can I change my profile information?</h5>
                        <p>Yes! Once logged in, go to "My Profile" from the user menu in the navigation bar. You can update your name and other account details there.</p>
                    </div>
                    
                    <div class="mb-0">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>Is my student ID required during registration?</h5>
                        <p>No, the student ID field is optional during registration. However, providing it helps us verify your student status and may unlock additional features in the future.</p>
                    </div>
                </div>
            </div>
            
            <!-- Using the System -->
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-laptop me-2"></i>Using the System</h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>How do I track a bus in real-time?</h5>
                        <p>After logging in, navigate to the "Live Map" page from the menu. You'll see an interactive map showing the current location of all active buses. Click on any bus marker to see more details.</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>How do I view bus schedules?</h5>
                        <p>Go to the "Schedules" page from the navigation menu. You'll see a table displaying all bus schedules including departure times, routes, and current status.</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>How do notifications work?</h5>
                        <p>Once logged in, you'll automatically receive notifications about bus arrivals, delays, schedule changes, and other important updates. You can view all notifications on the "Notifications" page.</p>
                    </div>
                    
                    <div class="mb-0">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>What do the different bus status indicators mean?</h5>
                        <p>
                            <strong>Active:</strong> Bus is currently operating and on route<br>
                            <strong>Inactive:</strong> Bus is not currently in service<br>
                            <strong>Scheduled:</strong> Bus trip is planned but hasn't started yet<br>
                            <strong>In Progress:</strong> Bus is actively running its route<br>
                            <strong>Completed:</strong> Bus has finished its scheduled route
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Technical Issues -->
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-tools me-2"></i>Technical Issues</h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>The map is not loading. What should I do?</h5>
                        <p>Make sure you have a stable internet connection. If the problem persists, try refreshing the page or clearing your browser cache. The map requires JavaScript to be enabled in your browser.</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>Bus locations are not updating. Why?</h5>
                        <p>Bus locations are updated every few seconds. If locations appear frozen, try refreshing the page. If you're on a mobile device, ensure you have a good internet connection.</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>I can't log in on my mobile phone. What's wrong?</h5>
                        <p>Make sure you're connected to the same network as the server (campus Wi-Fi or local network). The system uses relative paths and should work from any device on the network. If issues persist, try clearing your browser cache.</p>
                    </div>
                    
                    <div class="mb-0">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>What browsers are supported?</h5>
                        <p>Campus Connect works on all modern browsers including Google Chrome, Mozilla Firefox, Safari, Microsoft Edge, and Opera. For the best experience, we recommend using the latest version of your preferred browser.</p>
                    </div>
                </div>
            </div>
            
            <!-- Privacy & Security -->
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-shield-alt me-2"></i>Privacy & Security</h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>Is my personal information secure?</h5>
                        <p>Yes! We take security seriously. All passwords are encrypted using industry-standard hashing algorithms. Your personal information is stored securely and is never shared with third parties.</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>What data does Campus Connect collect?</h5>
                        <p>We collect only essential information: your name, email address, optional student ID, and usage data to improve the service. We do not track your location or collect any sensitive personal information.</p>
                    </div>
                    
                    <div class="mb-0">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>Can I delete my account?</h5>
                        <p>Yes, you can request account deletion by contacting the system administrator at info@must.ac.ug. A self-service account deletion feature will be added in future updates.</p>
                    </div>
                </div>
            </div>
            
            <!-- Support -->
            <div class="card mb-4">
                <div class="card-header">
                    <h4 class="mb-0"><i class="fas fa-life-ring me-2"></i>Support</h4>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>How can I report a bug or issue?</h5>
                        <p>Please use the Contact form on our <a href="<?php echo SITE_URL; ?>contact.php">Contact page</a> to report any bugs or issues. Provide as much detail as possible to help us resolve the problem quickly.</p>
                    </div>
                    
                    <div class="mb-4">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>Can I suggest new features?</h5>
                        <p>Absolutely! We welcome feature suggestions. Send your ideas through the <a href="<?php echo SITE_URL; ?>contact.php">Contact page</a>, and we'll consider them for future updates.</p>
                    </div>
                    
                    <div class="mb-0">
                        <h5 class="text-primary"><i class="fas fa-question me-2"></i>Who do I contact for urgent issues?</h5>
                        <p>For urgent technical issues, contact the transport office at +256 485 432 000 or email transport@must.ac.ug. For general inquiries, use info@must.ac.ug.</p>
                    </div>
                </div>
            </div>
            
            <!-- Still Have Questions? -->
            <div class="card bg-primary text-white">
                <div class="card-body text-center py-4">
                    <h4 class="mb-3">Still Have Questions?</h4>
                    <p class="mb-4">Can't find the answer you're looking for? We're here to help!</p>
                    <div>
                        <a href="<?php echo SITE_URL; ?>contact.php" class="btn btn-secondary btn-lg me-2">
                            <i class="fas fa-envelope me-2"></i>Contact Us
                        </a>
                        <a href="<?php echo SITE_URL; ?>help.php" class="btn btn-light btn-lg">
                            <i class="fas fa-question-circle me-2"></i>Visit Help Center
                        </a>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

