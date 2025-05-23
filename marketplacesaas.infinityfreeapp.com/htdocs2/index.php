<?php
// Start the session
session_start();

// Include database configuration
require_once 'config/db_config.php';

// Include common functions
require_once 'includes/functions.php';
require_once 'includes/helpers.php';

// Page title
$pageTitle = "Cross-Domain Enterprise Online Marketplace";

// Get all companies
$companies = getAllCompanies();

// Get top products across all companies
$topProducts = getTopProducts(5);
$topVisitedProducts = getTopVisitedProducts(5);
$newestProducts = getNewestProducts(5);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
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
    <link href="<?php echo getSiteUrl('css/marketplace-enhanced.css'); ?>" rel="stylesheet">
    <link href="<?php echo getSiteUrl('css/responsive-fixes.css'); ?>" rel="stylesheet">
    <!-- Cursor Effect JavaScript (loads disabled by default) -->
    <script src="<?php echo getSiteUrl('js/cursor-effects.js'); ?>" defer></script>
    <!-- Custom CSS for Cursor Effects -->
    <style>
        .cursor-toggle {
            position: fixed;
            bottom: 20px;
            left: 20px;
            z-index: 9999;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            justify-content: center;
            align-items: center;
            box-shadow: var(--shadow);
            cursor: pointer;
            transition: all var(--transition-normal) ease;
        }
        
        .cursor-toggle:hover {
            transform: scale(1.1);
            background: var(--primary-dark);
        }
        
        .cursor-toggle.active {
            background: var(--danger-color);
        }
        
        /* Additional responsive styles */
        @media (max-width: 576px) {
            .jumbotron h1 {
                font-size: 1.8rem;
            }
            .jumbotron p.lead {
                font-size: 1rem;
            }
            .card-img-top {
                height: 150px;
            }
            .btn {
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
            }
            .third-party-title {
                font-size: 1.5rem;
            }
            .third-party-content {
                padding: 1rem;
            }
            .icon-circle {
                width: 40px;
                height: 40px;
            }
        }
        
        /* Medium devices */
        @media (max-width: 768px) {
            .product-actions {
                opacity: 1;
                transform: translateY(0);
            }
            .navbar-brand {
                font-size: 1.2rem;
            }
            section h2 {
                font-size: 1.8rem;
            }
        }
        
        /* Fix for container overflow issues */
        .container {
            width: 100%;
            padding-right: 15px;
            padding-left: 15px;
            margin-right: auto;
            margin-left: auto;
            overflow-x: hidden;
        }
        
        body {
            overflow-x: hidden;
            width: 100%;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/navbar.php'; ?>

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="jumbotron" data-aos="fade-up">
            <h1 class="display-4">Welcome to the Enterprise Marketplace</h1>
            <p class="lead">Discover products and services from our partner companies all in one place.</p>
            
            <?php if (!isset($_SESSION['user_id'])): ?>
                <p>
                    <a href="<?php echo getSiteUrl('auth/login.php'); ?>" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt me-2"></i>Log In
                    </a>
                    <a href="<?php echo getSiteUrl('auth/register.php'); ?>" class="btn btn-outline-primary">
                        <i class="fas fa-user-plus me-2"></i>Register
                    </a>
                </p>
            <?php else: ?>
                <p>Welcome back, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>!</p>
            <?php endif; ?>
        </div>

        <!-- Partner Companies -->
        <section class="mt-5">
            <h2 class="mb-4" data-aos="fade-right">Our Partner Companies</h2>
            <div class="row">
                <?php foreach ($companies as $index => $company): ?>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                    <div class="card h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-circle me-3">
                                    <i class="fas fa-building"></i>
                                </div>
                                <h5 class="card-title mb-0"><?php echo htmlspecialchars($company['company_name']); ?></h5>
                            </div>
                            <p class="card-text"><?php echo htmlspecialchars($company['description']); ?></p>
                            <div class="d-flex mt-3">
                                <a href="<?php echo getSiteUrl('company_products.php?company_id=' . $company['company_id']); ?>" class="btn btn-primary me-2">
                                    <i class="fas fa-box-open me-1"></i> View Products
                                </a>
                                <a href="<?php echo htmlspecialchars($company['company_url']); ?>" class="btn btn-outline-secondary" target="_blank">
                                    <i class="fas fa-external-link-alt me-1"></i> Visit Website
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Third-Party Vendor Section with Cyberpunk Theme -->
        <section>
            <!-- Add the third-party vendor CSS -->
            <link href="<?php echo getSiteUrl('css/third-party-vendor.css'); ?>" rel="stylesheet">
            
            <div class="third-party-section" data-aos="fade-up">
                <div class="third-party-badge">Premium Partner</div>
                <div class="row g-0">
                    <div class="col-lg-7">
                        <div class="third-party-content">
                            <h2 class="third-party-title">Facebook Marketplace</h2>
                            <p class="third-party-subtitle">Connect with our exclusive third-party vendor network featuring premium products from Facebook Marketplace. Discover unique items with our cyberpunk-inspired shopping experience.</p>
                            
                            <div class="third-party-cta">
                                <a href="<?php echo getSiteUrl('facebook/facebook_public_listings.php'); ?>" class="tp-button">
                                    <i class="fas fa-shopping-cart"></i> View Products
                                </a>
                                <a href="https://www.facebook.com/marketplace/" target="_blank" class="tp-button tp-button-facebook">
                                    <i class="fab fa-facebook-square"></i> View Facebook Marketplace
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="third-party-image">
                            <!-- Image background is set in CSS -->
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Top Rated Products -->
        <section class="mt-5">
            <h2 class="mb-4" data-aos="fade-right">Top Rated Products</h2>
            <div class="row">
                <?php foreach ($topProducts as $index => $product): ?>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                    <div class="card h-100">
                        <div class="product-image-wrapper">
                            <?php if (!empty($product['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php endif; ?>
                            
                            <!-- Quick action buttons -->
                            <div class="product-actions">
                                <a href="<?php echo getSiteUrl('product_details.php?company_id=' . $product['company_id'] . '&product_id=' . $product['product_id']); ?>" class="action-btn" data-bs-toggle="tooltip" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?php echo getSiteUrl('contact_sales.php?company_id=' . $product['company_id'] . '&product_id=' . $product['product_id']); ?>" class="action-btn" data-bs-toggle="tooltip" title="Contact Sales">
                                    <i class="fas fa-envelope"></i>
                                </a>
                            </div>
                            
                            <!-- Badge for top products -->
                            <span class="badge-top">Top Rated</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                            
                            <!-- Star rating -->
                            <div class="d-flex align-items-center mb-2">
                                <div class="rating" data-rating="<?php echo $product['average_rating']; ?>">
                                    <!-- Rating stars will be inserted by JavaScript -->
                                </div>
                                <small class="text-muted ms-2">
                                    (<?php echo $product['review_count']; ?> reviews)
                                </small>
                            </div>
                            
                            <p class="card-text">
                                <small class="text-muted">
                                    From: <?php echo htmlspecialchars($product['company_name']); ?>
                                </small>
                            </p>
                            <a href="<?php echo getSiteUrl('product_details.php?company_id=' . $product['company_id'] . '&product_id=' . $product['product_id']); ?>" class="btn btn-primary w-100">
                                <i class="fas fa-info-circle me-1"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Most Visited Products -->
        <section class="mt-5">
            <h2 class="mb-4" data-aos="fade-right">Most Visited Products</h2>
            <div class="row">
                <?php foreach ($topVisitedProducts as $index => $product): ?>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                    <div class="card h-100">
                        <div class="product-image-wrapper">
                            <?php if (!empty($product['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php endif; ?>
                            
                            <!-- Quick action buttons -->
                            <div class="product-actions">
                                <a href="<?php echo getSiteUrl('product_details.php?company_id=' . $product['company_id'] . '&product_id=' . $product['product_id']); ?>" class="action-btn" data-bs-toggle="tooltip" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?php echo getSiteUrl('contact_sales.php?company_id=' . $product['company_id'] . '&product_id=' . $product['product_id']); ?>" class="action-btn" data-bs-toggle="tooltip" title="Contact Sales">
                                    <i class="fas fa-envelope"></i>
                                </a>
                            </div>
                            
                            <!-- Badge for popular products -->
                            <span class="badge-top" style="background: linear-gradient(45deg, #20bf55, #01baef);">Popular</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                            
                            <!-- Visit count with progress bar -->
                            <div class="mb-2">
                                <small class="text-muted d-block mb-1">Popularity</small>
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" 
                                         style="width: <?php echo min(100, ($product['visit_count'] / 10) * 100); ?>%" 
                                         aria-valuenow="<?php echo $product['visit_count']; ?>" 
                                         aria-valuemin="0" 
                                         aria-valuemax="10"></div>
                                </div>
                                <small class="text-muted d-block mt-1">
                                    <i class="fas fa-eye me-1"></i> <?php echo $product['visit_count']; ?> visits
                                </small>
                            </div>
                            
                            <p class="card-text">
                                <small class="text-muted">
                                    From: <?php echo htmlspecialchars($product['company_name']); ?>
                                </small>
                            </p>
                            <a href="<?php echo getSiteUrl('product_details.php?company_id=' . $product['company_id'] . '&product_id=' . $product['product_id']); ?>" class="btn btn-primary w-100">
                                <i class="fas fa-info-circle me-1"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>

        <!-- Newest Products -->
        <section class="mt-5">
            <h2 class="mb-4" data-aos="fade-right">Newest Products</h2>
            <div class="row">
                <?php foreach ($newestProducts as $index => $product): ?>
                <div class="col-md-4 mb-4" data-aos="fade-up" data-aos-delay="<?php echo $index * 100; ?>">
                    <div class="card h-100">
                        <div class="product-image-wrapper">
                            <?php if (!empty($product['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php endif; ?>
                            
                            <!-- Quick action buttons -->
                            <div class="product-actions">
                                <a href="<?php echo getSiteUrl('product_details.php?company_id=' . $product['company_id'] . '&product_id=' . $product['product_id']); ?>" class="action-btn" data-bs-toggle="tooltip" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="<?php echo getSiteUrl('contact_sales.php?company_id=' . $product['company_id'] . '&product_id=' . $product['product_id']); ?>" class="action-btn" data-bs-toggle="tooltip" title="Contact Sales">
                                    <i class="fas fa-envelope"></i>
                                </a>
                            </div>
                            
                            <!-- Badge for new products -->
                            <span class="badge-new">New</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                            
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-calendar-alt text-primary me-2"></i>
                                <small class="text-muted">
                                    Added: <?php echo date('M d, Y', strtotime($product['created_at'])); ?>
                                </small>
                            </div>
                            
                            <p class="card-text">
                                <small class="text-muted">
                                    From: <?php echo htmlspecialchars($product['company_name']); ?>
                                </small>
                            </p>
                            <a href="<?php echo getSiteUrl('product_details.php?company_id=' . $product['company_id'] . '&product_id=' . $product['product_id']); ?>" class="btn btn-primary w-100">
                                <i class="fas fa-info-circle me-1"></i> View Details
                            </a>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </section>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <!-- Cursor effect toggle button -->
    <button class="cursor-toggle active" id="toggleCursorEffect" title="Toggle Snowflake Cursor Effect (Press ESC to disable)">
        <i class="fas fa-times"></i>
    </button>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- AOS Animation Library -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <!-- Custom JavaScript -->
    <script src="<?php echo getSiteUrl('js/animations.js'); ?>"></script>
    
    <!-- Initialize AOS -->
    <script>
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
        
        // Toggle cursor effect
        document.getElementById('toggleCursorEffect').addEventListener('click', function() {
            this.classList.toggle('active');
            if (this.classList.contains('active')) {
                this.innerHTML = '<i class="fas fa-times"></i>';
                // Enable cursor effect
                if (window.SnowflakeCursor) {
                    window.SnowflakeCursor.start();
                }
            } else {
                this.innerHTML = '<i class="fas fa-snowflake"></i>';
                // Disable cursor effect
                if (window.SnowflakeCursor) {
                    window.SnowflakeCursor.stop();
                }
            }
        });
    </script>
</body>
</html> 