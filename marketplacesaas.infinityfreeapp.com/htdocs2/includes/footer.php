<?php
/**
 * Common Footer Template
 * 
 * Included at the bottom of all public-facing pages
 */

// Make sure we have access to site configuration
if (!function_exists('getSiteUrl')) {
    // Include site configuration if not already included
    require_once __DIR__ . '/../config/site_config.php';
}

// Get current year for copyright
$current_year = date('Y');
?>

    <!-- Main Content Ends -->
    
    <!-- Footer -->
    <footer class="footer mt-5 py-4 bg-dark text-white">
    <div class="container">
        <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5>Enterprise Marketplace</h5>
                    <p class="text-muted small">
                        Your one-stop shop for enterprise software solutions.
                        Find the best products from top companies all in one place.
                    </p>
                    <p class="small mb-0">
                        &copy; <?php echo $current_year; ?> Enterprise Marketplace<br>
                        All Rights Reserved
                    </p>
            </div>
                <div class="col-lg-3 mb-4 mb-lg-0">
                    <h5>Companies</h5>
                <ul class="list-unstyled">
                        <?php foreach ($config['companies'] as $id => $company): ?>
                            <li class="mb-2">
                                <a href="<?php echo getSiteUrl('company_products.php?company_id=' . $id); ?>" class="text-white-50 text-decoration-none">
                                    <?php echo htmlspecialchars($company['name']); ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>
                <div class="col-lg-2 mb-4 mb-lg-0">
                    <h5>Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="<?php echo getSiteUrl(); ?>" class="text-white-50 text-decoration-none">Home</a></li>
                        <li class="mb-2"><a href="<?php echo getSiteUrl('all_products.php'); ?>" class="text-white-50 text-decoration-none">Products</a></li>
                        <li class="mb-2"><a href="<?php echo getSiteUrl('top_products.php'); ?>" class="text-white-50 text-decoration-none">Top Products</a></li>
                        <li class="mb-2"><a href="<?php echo getSiteUrl('about.php'); ?>" class="text-white-50 text-decoration-none">About Us</a></li>
                        <li class="mb-2"><a href="<?php echo getSiteUrl('contact_sales.php'); ?>" class="text-white-50 text-decoration-none">Contact</a></li>
                    </ul>
        </div>
                <div class="col-lg-3">
                    <h5>My Account</h5>
                    <ul class="list-unstyled">
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <li class="mb-2"><a href="<?php echo getSiteUrl('user/profile.php'); ?>" class="text-white-50 text-decoration-none">My Profile</a></li>
                            <li class="mb-2"><a href="<?php echo getSiteUrl('user/activity.php'); ?>" class="text-white-50 text-decoration-none">My Activity</a></li>
                            <li class="mb-2"><a href="<?php echo getSiteUrl('user/my_reviews.php'); ?>" class="text-white-50 text-decoration-none">My Reviews</a></li>
                            <li class="mb-2"><a href="<?php echo getSiteUrl('user/visit_history.php'); ?>" class="text-white-50 text-decoration-none">Visit History</a></li>
                            <li class="mb-2"><a href="<?php echo getSiteUrl('auth/logout.php'); ?>" class="text-white-50 text-decoration-none">Logout</a></li>
                        <?php else: ?>
                            <li class="mb-2"><a href="<?php echo getSiteUrl('auth/login.php'); ?>" class="text-white-50 text-decoration-none">Login</a></li>
                            <li class="mb-2"><a href="<?php echo getSiteUrl('auth/register.php'); ?>" class="text-white-50 text-decoration-none">Register</a></li>
                        <?php endif; ?>
                    </ul>
            </div>
        </div>
    </div>
</footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="<?php echo getSiteUrl('js/marketplace.js'); ?>"></script>
    
    <!-- Chatbot Integration -->
    <?php include_once __DIR__ . '/chatbot-integration.php'; ?>
    
    <!-- Chatbot Backup Loader -->
    <script src="<?php echo getSiteUrl('js/chatbot-loader.js'); ?>"></script>
</body>
</html> 