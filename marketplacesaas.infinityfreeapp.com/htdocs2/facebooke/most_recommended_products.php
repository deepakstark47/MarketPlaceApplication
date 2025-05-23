<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start the session (for tracking views even if not logged in)
session_start();

// Include database configuration
require_once '../config/db_config.php';

// Include common functions
require_once '../includes/functions.php';
require_once '../includes/helpers.php';

// Page title
$pageTitle = "Most Recommended Facebook Products";

// Get the most recommended products (limit to 10)
$recommendedProducts = getMostRecommendedFacebookProducts(10);

// Function to truncate text with ellipsis
function truncateText($text, $length = 100) {
    if(strlen($text) <= $length) {
        return $text;
    }
    
    $text = substr($text, 0, $length);
    $text = substr($text, 0, strrpos($text, ' '));
    return $text . '...';
}

// Function to format date to a more readable format
function formatDate($date) {
    $timestamp = strtotime($date);
    return date('M j, Y', $timestamp);
}

// Function to format price properly
function formatPrice($price) {
    if (empty($price)) {
        return "Price not specified";
    }
    return '$' . number_format((float)$price, 2);
}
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
    <!-- Cyberpunk Facebook CSS -->
    <link href="<?php echo getSiteUrl('css/cyberpunk-facebook.css'); ?>" rel="stylesheet">
    <!-- Custom CSS for general site -->
    <link href="<?php echo getSiteUrl('css/premium-theme.css'); ?>" rel="stylesheet">
    <style>
        .thumbs-up {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background-color: rgba(0, 0, 0, 0.6);
            color: white;
            padding: 5px 10px;
            border-radius: 50px;
            font-size: 0.9rem;
            z-index: 10;
        }
        .price-tag {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: rgba(0, 0, 0, 0.6);
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.9rem;
            z-index: 10;
        }
        .condition-badge {
            position: absolute;
            top: 45px;
            right: 10px;
            background-color: rgba(255, 255, 255, 0.8);
            color: #333;
            padding: 3px 8px;
            border-radius: 5px;
            font-size: 0.8rem;
            z-index: 10;
        }
        .category-badge {
            display: inline-block;
            margin-right: 5px;
            background-color: #f0f2f5;
            color: #444;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 0.8rem;
        }
        .recommended-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color: #ffb700;
            color: #333;
            padding: 5px 10px;
            font-size: 0.8rem;
            border-radius: 5px;
            z-index: 10;
        }
        .rank-badge {
            position: absolute;
            left: -10px;
            top: -10px;
            width: 40px;
            height: 40px;
            background-color: #4267B2;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            border: 2px solid white;
            z-index: 20;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include '../includes/navbar.php'; ?>

    <!-- Main Content -->
    <div class="cp-container">
        <div class="container">
            <div class="cp-header">
                <h1 class="cp-title">Most Recommended Products</h1>
                <p class="cp-subtitle">These products have received the most thumbs up from our community. See what others are loving on the marketplace!</p>
                
                <a href="facebook_public_listings.php" class="cp-button">
                    <i class="fas fa-arrow-left me-2"></i> Back to All Products
                </a>
                
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="facebook_products.php" class="cp-button ms-2">
                        <i class="fas fa-plus me-2"></i> Manage Your Listings
                    </a>
                <?php endif; ?>
            </div>
            
            <?php if (empty($recommendedProducts)): ?>
                <div class="text-center mt-5">
                    <div class="cp-loading"></div>
                    <p class="mt-3">No recommended products available at the moment. Check back soon!</p>
                </div>
            <?php else: ?>
                <div class="cp-grid">
                    <?php foreach ($recommendedProducts as $index => $product): ?>
                        <div class="cp-card">
                            <div class="rank-badge"><?php echo $index + 1; ?></div>
                            
                            <div class="recommended-badge">
                                <i class="fas fa-award me-1"></i> Recommended
                            </div>
                            
                            <?php if (isset($product['price']) && $product['price'] > 0): ?>
                                <div class="price-tag"><?php echo formatPrice($product['price']); ?></div>
                            <?php endif; ?>
                            
                            <?php if (!empty($product['product_condition'])): ?>
                                <div class="condition-badge"><?php echo htmlspecialchars($product['product_condition']); ?></div>
                            <?php endif; ?>
                            
                            <div class="thumbs-up">
                                <i class="fas fa-thumbs-up me-1"></i> <?php echo (int)$product['thumbs_up_count']; ?>
                            </div>
                            
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['product_title']); ?>" class="cp-card-image">
                            
                            <div class="cp-card-body">
                                <h3 class="cp-card-title"><?php echo htmlspecialchars($product['product_title']); ?></h3>
                                
                                <?php if (!empty($product['category'])): ?>
                                    <div class="mb-2">
                                        <span class="category-badge">
                                            <i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($product['category']); ?>
                                        </span>
                                    </div>
                                <?php endif; ?>
                                
                                <p class="cp-card-description"><?php echo htmlspecialchars(truncateText($product['product_description'], 150)); ?></p>
                                
                                <div class="d-flex align-items-center mb-3">
                                    <small class="text-muted me-3">
                                        <i class="fas fa-user me-1"></i> 
                                        <?php echo htmlspecialchars($product['username']); ?>
                                    </small>
                                    <small class="text-muted">
                                        <i class="far fa-calendar-alt me-1"></i> 
                                        <?php echo formatDate($product['created_at']); ?>
                                    </small>
                                </div>
                                
                                <?php if (!empty($product['avg_rating'])): ?>
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="me-2">Rating:</div>
                                            <?php 
                                            $rating = round($product['avg_rating'] * 2) / 2; // Round to nearest 0.5
                                            for ($i = 1; $i <= 5; $i++): 
                                                if ($i <= $rating): ?>
                                                    <i class="fas fa-star text-warning"></i>
                                                <?php elseif ($i - 0.5 == $rating): ?>
                                                    <i class="fas fa-star-half-alt text-warning"></i>
                                                <?php else: ?>
                                                    <i class="far fa-star text-warning"></i>
                                                <?php endif;
                                            endfor; ?>
                                            <span class="ms-2">(<?php echo number_format($rating, 1); ?>)</span>
                                        </div>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="cp-card-footer">
                                    <a href="<?php echo htmlspecialchars($product['product_url']); ?>" target="_blank" class="cp-button">
                                        <i class="fas fa-external-link-alt me-2"></i> View on Facebook
                                    </a>
                                    
                                    <a href="product_details.php?fb_product_id=<?php echo $product['fb_product_id']; ?>" class="cp-button cp-button-secondary">
                                        <i class="fas fa-info-circle me-2"></i> Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Add some cyberpunk elements with JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Create glitch effect on hover for cards
            const cards = document.querySelectorAll('.cp-card');
            
            cards.forEach(card => {
                card.addEventListener('mouseover', function() {
                    this.style.transform = 'translateY(-10px) scale(1.02)';
                    this.style.transition = 'all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1)';
                    
                    // Random glitch effect
                    if (Math.random() > 0.7) {
                        this.style.filter = 'hue-rotate(' + (Math.random() * 360) + 'deg)';
                        setTimeout(() => {
                            this.style.filter = 'none';
                        }, 150);
                    }
                });
                
                card.addEventListener('mouseout', function() {
                    this.style.transform = 'translateY(0) scale(1)';
                    this.style.filter = 'none';
                });
            });
            
            // Add parallax effect to container
            const container = document.querySelector('.cp-container');
            
            document.addEventListener('mousemove', function(e) {
                const x = e.clientX / window.innerWidth;
                const y = e.clientY / window.innerHeight;
                
                container.style.backgroundPosition = `${x * 50}px ${y * 50}px`;
            });
        });
    </script>

    <!-- Bootstrap JS with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>
</body>
</html> 