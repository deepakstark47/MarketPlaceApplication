<?php
require_once dirname(__FILE__) . '/config/site_config.php';

// Determine if we're in a subdirectory
$isInSubdir = strpos($_SERVER['PHP_SELF'], '/products/') !== false 
    || strpos($_SERVER['PHP_SELF'], '/admin/') !== false;

// Set the base path for links
$footerBasePath = $isInSubdir ? '../' : '';
?>
<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3><i class="fas fa-chart-bar"></i> <?php echo $config['company_name']; ?></h3>
                <p><?php echo $config['company_description']; ?> since 2025.</p>
                <div class="social-icons">
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-github"></i></a>
                </div>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="<?php echo $footerBasePath; ?>index.php">Home</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>about.php">About</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>services.php">Solutions</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>products.php">Products</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>top_products.php">Top Products</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>contacts.php">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Solutions</h3>
                <ul>
                    <li><a href="<?php echo $footerBasePath; ?>services.php#analytics">Data Analytics</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>services.php#visualization">Data Visualization</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>services.php#integration">Data Integration</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>services.php#ai">AI & Machine Learning</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>services.php#consulting">Data Consulting</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p><i class="fas fa-map-marker-alt"></i> 456 Data Avenue, Analytics City</p>
                <p><i class="fas fa-phone"></i> +1 (555) 987-6543</p>
                <p><i class="fas fa-envelope"></i> <?php echo getSetting('admin_email', 'info@dataspheresolutions.com'); ?></p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo $config['company_name']; ?>. All rights reserved.</p>
        </div>
    </div>
</footer>

<style>
.social-icons {
    margin-top: 15px;
    display: flex;
    gap: 10px;
}

.social-icons a {
    color: rgba(255, 255, 255, 0.7);
    font-size: 1.2rem;
    transition: var(--transition);
}

.social-icons a:hover {
    color: var(--secondary-color);
    transform: translateY(-3px);
}

footer .footer-section {
    flex: 1;
    min-width: 200px;
}

@media (max-width: 992px) {
    .footer-content {
        grid-template-columns: repeat(2, 1fr);
        gap: 30px;
    }
}

@media (max-width: 576px) {
    .footer-content {
        grid-template-columns: 1fr;
    }
}
</style> 