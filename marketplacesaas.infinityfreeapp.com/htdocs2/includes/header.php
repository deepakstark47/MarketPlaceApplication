<?php
/**
 * Common Header Template
 * 
 * Included at the top of all public-facing pages
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Make sure we have access to site configuration
if (!function_exists('getSiteUrl')) {
    // Include site configuration if not already included
    require_once __DIR__ . '/../config/site_config.php';
}

// Get page title from calling script or use default
$page_title = isset($page_title) ? $page_title . ' - ' . $config['site_title'] : $config['site_title'];

// Check if user is logged in
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? ($_SESSION['first_name'] ?? 'User') : '';

// Generate tracking script if tracking is enabled
$enable_tracking = getSetting('enable_tracking', true);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo htmlspecialchars($page_title); ?></title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <link href="<?php echo getSiteUrl('css/marketplace.css'); ?>" rel="stylesheet">
    
    <!-- Common meta tags for better SEO and sharing -->
    <meta name="description" content="Enterprise Marketplace - Discover products and services from our partner companies all in one place.">
    <meta name="keywords" content="marketplace, enterprise, products, services, online shopping">
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta property="og:description" content="Enterprise Marketplace - Discover products and services from our partner companies all in one place.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo getSiteUrl(); ?>">
    <meta property="og:image" content="<?php echo getSiteUrl('images/marketplace-og-image.jpg'); ?>">
    
    <!-- Ensure proper rendering and touch zooming -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="theme-color" content="#4361ee">
    
    <?php if ($enable_tracking): ?>
    <!-- Page tracking script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Track page visit using JavaScript
            // This is a fallback for any page that doesn't have server-side tracking
            fetch('<?php echo getSiteUrl('tracking/record.php'); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    page_url: window.location.href,
                    page_title: document.title,
                    referrer: document.referrer
                })
            }).catch(function(error) {
                console.log('Tracking request failed:', error);
            });
        });
    </script>
    <?php endif; ?>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="<?php echo getSiteUrl(); ?>">
                <i class="fas fa-store me-2"></i><?php echo htmlspecialchars($config['site_title']); ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo getSiteUrl(); ?>">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo getSiteUrl('all_products.php'); ?>">Products</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo getSiteUrl('top_products.php'); ?>">Top Products</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            Companies
                        </a>
                        <ul class="dropdown-menu">
                            <?php foreach ($config['companies'] as $id => $company): ?>
                                <li>
                                    <a class="dropdown-item" href="<?php echo getSiteUrl('company_products.php?company_id=' . $id); ?>">
                                        <?php echo htmlspecialchars($company['name']); ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo getSiteUrl('about.php'); ?>">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo getSiteUrl('contact_sales.php'); ?>">Contact</a>
                    </li>
                </ul>
                
                <div class="d-flex">
                    <form class="d-flex me-2" action="<?php echo getSiteUrl('search.php'); ?>" method="get">
                        <input class="form-control me-2" type="search" name="q" placeholder="Search products...">
                        <button class="btn btn-light" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </form>
                    
                    <?php if ($is_logged_in): ?>
                        <div class="dropdown">
                            <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i> <?php echo htmlspecialchars($user_name); ?>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?php echo getSiteUrl('user/profile.php'); ?>">My Profile</a></li>
                                <li><a class="dropdown-item" href="<?php echo getSiteUrl('user/activity.php'); ?>">My Activity</a></li>
                                <li><a class="dropdown-item" href="<?php echo getSiteUrl('user/my_reviews.php'); ?>">My Reviews</a></li>
                                <li><a class="dropdown-item" href="<?php echo getSiteUrl('user/visit_history.php'); ?>">Visit History</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?php echo getSiteUrl('auth/logout.php'); ?>">Logout</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?php echo getSiteUrl('auth/login.php'); ?>" class="btn btn-light me-2">Login</a>
                        <a href="<?php echo getSiteUrl('auth/register.php'); ?>" class="btn btn-outline-light">Register</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
    
    <!-- Main Content Begins --> 