<?php
// Include site configuration if not already included
if (!function_exists('getConfig')) {
    require_once dirname(__FILE__) . '/config/site_config.php';
}

// Determine if we're in a subdirectory
$isInSubdir = strpos($_SERVER['PHP_SELF'], '/products/') !== false 
    || strpos($_SERVER['PHP_SELF'], '/admin/') !== false;

// Set the base path for links
$footerBasePath = $isInSubdir ? '../' : '';

// Get company information from config
$siteTitle = getConfig('site.title');
$siteAddress = getConfig('site.address');
$sitePhone = getConfig('site.phone');
$siteEmail = getConfig('site.email');
$marketplaceUrl = getConfig('urls.marketplace');

// Get social media links
$facebookUrl = getConfig('social.facebook');
$twitterUrl = getConfig('social.twitter');
$linkedinUrl = getConfig('social.linkedin');
$instagramUrl = getConfig('social.instagram');
?>
<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3><?php echo htmlspecialchars($siteTitle); ?></h3>
                <p>Delivering cutting-edge solutions since 2025.</p>
                <!-- Social media links -->
                <div class="social-links">
                    <?php if ($facebookUrl): ?>
                    <a href="<?php echo htmlspecialchars($facebookUrl); ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>
                    <?php endif; ?>
                    
                    <?php if ($twitterUrl): ?>
                    <a href="<?php echo htmlspecialchars($twitterUrl); ?>" target="_blank"><i class="fab fa-twitter"></i></a>
                    <?php endif; ?>
                    
                    <?php if ($linkedinUrl): ?>
                    <a href="<?php echo htmlspecialchars($linkedinUrl); ?>" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                    <?php endif; ?>
                    
                    <?php if ($instagramUrl): ?>
                    <a href="<?php echo htmlspecialchars($instagramUrl); ?>" target="_blank"><i class="fab fa-instagram"></i></a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="footer-section">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="<?php echo $footerBasePath; ?>index.php">Home</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>about.php">About</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>services.php">Services</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>products.php">Products</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>users.php">Users Directory</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>contacts.php">Contact</a></li>
                    <li><a href="<?php echo htmlspecialchars($marketplaceUrl); ?>" target="_blank">Marketplace</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact Us</h3>
                <p><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($siteAddress); ?></p>
                <p><i class="fas fa-phone"></i> <?php echo htmlspecialchars($sitePhone); ?></p>
                <p><i class="fas fa-envelope"></i> <?php echo htmlspecialchars($siteEmail); ?></p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($siteTitle); ?>. All rights reserved.</p>
        </div>
    </div>
</footer>

<style>
.social-links {
    margin-top: 15px;
}
.social-links a {
    display: inline-block;
    margin-right: 10px;
    background-color: rgba(255, 255, 255, 0.2);
    width: 36px;
    height: 36px;
    border-radius: 50%;
    text-align: center;
    line-height: 36px;
    color: #fff;
    transition: background-color 0.3s ease;
}
.social-links a:hover {
    background-color: var(--primary-color);
}
</style> 