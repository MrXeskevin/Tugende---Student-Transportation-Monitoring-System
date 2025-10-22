    </main>
    <footer class="bg-dark text-white mt-5 py-4">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5 class="text-gold mb-3">Campus Connect</h5>
                    <p class="text-muted">Student Transportation Monitoring System for Mbarara University of Science and Technology</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5 class="text-gold mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo SITE_URL; ?>" class="text-muted text-decoration-none">Home</a></li>
                        <li><a href="<?php echo SITE_URL; ?>about.php" class="text-muted text-decoration-none">About</a></li>
                        <li><a href="<?php echo SITE_URL; ?>contact.php" class="text-muted text-decoration-none">Contact Us</a></li>
                        <li><a href="<?php echo SITE_URL; ?>faqs.php" class="text-muted text-decoration-none">FAQs</a></li>
                        <li><a href="<?php echo SITE_URL; ?>help.php" class="text-muted text-decoration-none">Help</a></li>
                        <li><a href="<?php echo SITE_URL; ?>privacy.php" class="text-muted text-decoration-none">Privacy Policy</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-3">
                    <h5 class="text-gold mb-3">Contact Info</h5>
                    <p class="text-muted">
                        <i class="fas fa-phone me-2"></i>+256 485 432 000<br>
                        <i class="fas fa-envelope me-2"></i>info@must.ac.ug<br>
                        <i class="fas fa-map-marker-alt me-2"></i>Mbarara, Uganda
                    </p>
                </div>
            </div>
            <hr class="bg-secondary">
            <div class="text-center text-muted">
                <p class="mb-0">&copy; 2025 Campus Connect | Mbarara University of Science and Technology - Succeed we must</p>
            </div>
        </div>
    </footer>

    <script src="https://maps.googleapis.com/maps/api/js?key=<?php echo GOOGLE_MAPS_API_KEY; ?>"></script>
    <script src="<?php echo SITE_URL; ?>assets/js/main.js"></script>
    <script src="<?php echo SITE_URL; ?>assets/js/custom-interactions.js"></script>
    <?php if (isset($additional_js)) echo $additional_js; ?>
</body>
</html>
