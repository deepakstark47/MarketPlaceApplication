<?php
// Start the session
session_start();

// Include database configuration
require_once 'config/db_config.php';

// Include common functions
require_once 'includes/functions.php';
require_once 'includes/helpers.php';

// Page title
$pageTitle = "About Us - Enterprise Marketplace";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Google Font - Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- AOS Animation library -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo getSiteUrl('css/premium-theme.css'); ?>" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/navbar.php'; ?>

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-8" data-aos="fade-up">
                <h1 class="mb-4">About Enterprise Marketplace</h1>
                <p class="lead">Your one-stop shop for products and services from our partner companies.</p>
                
                <div class="card mb-4">
                    <div class="card-body">
                        <h2>Our Mission</h2>
                        <p>Enterprise Marketplace is dedicated to connecting businesses and consumers with high-quality products and services from our carefully selected partner companies. We strive to create a seamless shopping experience across multiple vendors, making it easier for you to find exactly what you need.</p>
                    </div>
                </div>
                
                <div class="card mb-4">
                    <div class="card-body">
                        <h2>Our Partner Companies</h2>
                        <p>We work with industry-leading companies to bring you the best products and services:</p>
                        
                        <div class="row mt-4">
                            <?php 
                            $companies = getAllCompanies();
                            foreach ($companies as $company): 
                            ?>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="icon-circle me-3">
                                        <i class="fas fa-building"></i>
                                    </div>
                                    <div>
                                        <h5 class="mb-0"><?php echo htmlspecialchars($company['company_name']); ?></h5>
                                        <p class="mb-0 small"><?php echo htmlspecialchars($company['description']); ?></p>
                                        <a href="<?php echo htmlspecialchars($company['company_url']); ?>" target="_blank" class="small">Visit Website</a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="card mb-4">
                    <div class="card-body">
                        <h2>Special Features</h2>
                        <div class="row mt-4">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="icon-circle me-3">
                                        <i class="fab fa-facebook"></i>
                                    </div>
                                    <div>
                                        <h5>Facebook Marketplace Integration</h5>
                                        <p>Explore our unique cyberpunk-themed interface to browse products from Facebook Marketplace vendors.</p>
                                        <a href="<?php echo getSiteUrl('facebook/facebook_public_listings.php'); ?>" class="btn btn-sm btn-primary">Explore Now</a>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="icon-circle me-3">
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <div>
                                        <h5>Curated Collections</h5>
                                        <p>Discover our hand-picked selections of top-rated products across all our partner companies.</p>
                                        <a href="<?php echo getSiteUrl('top_products.php'); ?>" class="btn btn-sm btn-primary">View Top Products</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header">
                        <h3>Contact Us</h3>
                    </div>
                    <div class="card-body">
                        <p>Get in touch with our support team:</p>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-phone text-primary me-2"></i>
                                <h5 class="mb-0">Phone</h5>
                            </div>
                            <p class="mb-0">+1 (800) 555-2938</p>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-envelope text-primary me-2"></i>
                                <h5 class="mb-0">Email</h5>
                            </div>
                            <p class="mb-0">support@marketlux.io</p>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                <h5 class="mb-0">Address</h5>
                            </div>
                            <p class="mb-0">123 Market Street<br>
                            Suite 456<br>
                            San Francisco, CA 94105</p>
                        </div>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-clock text-primary me-2"></i>
                                <h5 class="mb-0">Hours</h5>
                            </div>
                            <p class="mb-0">Monday - Friday: 9:00 AM - 6:00 PM<br>
                            Saturday: 10:00 AM - 4:00 PM<br>
                            Sunday: Closed</p>
                        </div>
                        
                        <div class="d-grid mt-4">
                            <a href="mailto:support@marketlux.io" class="btn btn-primary">
                                <i class="fas fa-envelope me-2"></i> Email Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Initialize AOS -->
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
    </script>
</body>
</html> 