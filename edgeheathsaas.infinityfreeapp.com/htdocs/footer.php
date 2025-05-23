<?php
require_once dirname(__FILE__) . '/config/site_config.php';

// Determine if we're in a subdirectory
$isInSubdir = strpos($_SERVER['PHP_SELF'], '/products/') !== false 
    || strpos($_SERVER['PHP_SELF'], '/admin/') !== false;

// Set the base path for links
$footerBasePath = $isInSubdir ? '../' : '';
?>
<footer class="futureedge-footer">
    <div class="footer-wave">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 120">
            <path fill="#ffffff" fill-opacity="1" d="M0,96L48,85.3C96,75,192,53,288,48C384,43,480,53,576,58.7C672,64,768,64,864,53.3C960,43,1056,21,1152,16C1248,11,1344,21,1392,26.7L1440,32L1440,0L1392,0C1344,0,1248,0,1152,0C1056,0,960,0,864,0C768,0,672,0,576,0C480,0,384,0,288,0C192,0,96,0,48,0L0,0Z"></path>
        </svg>
    </div>
    <div class="container">
        <div class="footer-content">
            <div class="footer-section about">
                <h3><i class="fas fa-heartbeat"></i> <?php echo $config['company_name']; ?> <span>Health</span></h3>
                <p><?php echo $config['company_description']; ?> since <?php echo $config['company_founding_year']; ?>.</p>
                <div class="social-icons">
                    <a href="<?php echo getSocialLink('linkedin'); ?>" aria-label="LinkedIn"><i class="fab fa-linkedin"></i></a>
                    <a href="<?php echo getSocialLink('twitter'); ?>" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="<?php echo getSocialLink('facebook'); ?>" aria-label="Facebook"><i class="fab fa-facebook"></i></a>
                    <a href="<?php echo getSocialLink('instagram'); ?>" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="footer-section links">
                <h3>Quick Links</h3>
                <ul>
                    <li><a href="<?php echo $footerBasePath; ?>index.php">Home</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>about.php">About Us</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>services.php">Healthcare Solutions</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>products.php">Products</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>top_products.php">Top Products</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>contact_sales.php">Contact</a></li>
                </ul>
            </div>
            <div class="footer-section solutions">
                <h3>Healthcare Solutions</h3>
                <ul>
                    <li><a href="<?php echo $footerBasePath; ?>healthcare-solutions.php#diagnostics">AI Diagnostics</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>healthcare-solutions.php#monitoring">Remote Monitoring</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>healthcare-solutions.php#telemedicine">Telemedicine</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>healthcare-solutions.php#genomics">Genomics Research</a></li>
                    <li><a href="<?php echo $footerBasePath; ?>products.php">Healthcare Products</a></li>
                </ul>
            </div>
            <div class="footer-section contact">
                <h3>Contact Us</h3>
                <p><i class="fas fa-map-marker-alt"></i> <?php echo getContactInfo('address'); ?></p>
                <p><i class="fas fa-phone"></i> <?php echo getContactInfo('phone'); ?></p>
                <p><i class="fas fa-envelope"></i> <?php echo getContactInfo('email'); ?></p>
                <a href="<?php echo $footerBasePath; ?>contact_sales.php" class="contact-btn">Get in Touch</a>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> <?php echo $config['company_name']; ?>. All rights reserved.</p>
            <div class="footer-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Sitemap</a>
            </div>
        </div>
    </div>
</footer>

<style>
:root {
    --primary-color: #0066cc;
    --primary-dark: #004c99;
    --primary-light: #e6f2ff;
    --secondary-color: #00cc99;
    --accent-color: #ff3366;
    --footer-bg: #0a2540;
    --footer-text: #ffffff;
    --footer-link: #a7c0e2;
    --transition: all 0.3s ease;
}

.futureedge-footer {
    background-color: var(--footer-bg);
    color: var(--footer-text);
    position: relative;
    padding: 60px 0 20px;
    margin-top: 50px;
}

.footer-wave {
    position: absolute;
    top: -120px;
    left: 0;
    width: 100%;
    overflow: hidden;
    line-height: 0;
}

.footer-content {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    gap: 40px;
    margin-bottom: 40px;
}

.footer-section {
    flex: 1 0 250px;
}

.footer-section h3 {
    font-family: 'Poppins', sans-serif;
    color: #ffffff;
    margin-bottom: 20px;
    font-weight: 600;
    display: flex;
    align-items: center;
    font-size: 1.25rem;
}

.footer-section h3 i {
    margin-right: 10px;
    color: var(--accent-color);
}

.footer-section h3 span {
    color: var(--secondary-color);
}

.footer-section.about p {
    margin-bottom: 20px;
    color: var(--footer-link);
    line-height: 1.6;
}

.footer-section ul {
    list-style: none;
    padding: 0;
}

.footer-section ul li {
    margin-bottom: 12px;
}

.footer-section ul li a {
    color: var(--footer-link);
    text-decoration: none;
    transition: var(--transition);
    display: inline-block;
}

.footer-section ul li a:hover {
    color: var(--secondary-color);
    transform: translateX(5px);
}

.footer-section.contact p {
    display: flex;
    align-items: center;
    margin-bottom: 15px;
    color: var(--footer-link);
}

.footer-section.contact p i {
    margin-right: 10px;
    color: var(--accent-color);
    width: 20px;
    text-align: center;
}

.contact-btn {
    display: inline-block;
    background-color: var(--accent-color);
    color: white;
    padding: 10px 20px;
    border-radius: 30px;
    margin-top: 15px;
    text-decoration: none;
    transition: var(--transition);
    font-weight: 600;
    font-size: 0.9rem;
}

.contact-btn:hover {
    background-color: #e62e5c;
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(230, 46, 92, 0.3);
}

.social-icons {
    display: flex;
    gap: 15px;
}

.social-icons a {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    background-color: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    color: #ffffff;
    font-size: 1rem;
    transition: var(--transition);
}

.social-icons a:hover {
    background-color: var(--accent-color);
    transform: translateY(-3px);
    box-shadow: 0 5px 15px rgba(255, 255, 255, 0.1);
}

.footer-bottom {
    border-top: 1px solid rgba(255, 255, 255, 0.1);
    padding-top: 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
}

.footer-bottom p {
    font-size: 0.9rem;
    color: var(--footer-link);
}

.footer-links {
    display: flex;
    gap: 20px;
}

.footer-links a {
    color: var(--footer-link);
    text-decoration: none;
    font-size: 0.9rem;
    transition: var(--transition);
}

.footer-links a:hover {
    color: var(--secondary-color);
}

@media (max-width: 992px) {
    .footer-content {
        gap: 30px;
    }
    
    .footer-section {
        flex: 1 0 calc(50% - 30px);
    }
}

@media (max-width: 768px) {
    .footer-bottom {
        flex-direction: column;
        text-align: center;
    }
    
    .footer-links {
        justify-content: center;
    }
}

@media (max-width: 576px) {
    .footer-section {
        flex: 1 0 100%;
    }
}
</style> 