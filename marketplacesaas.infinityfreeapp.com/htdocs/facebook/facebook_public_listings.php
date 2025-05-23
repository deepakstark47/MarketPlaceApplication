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
$pageTitle = "Facebook Marketplace Public Listings";

// Get query parameters
$sortBy = $_GET['sort'] ?? 'newest';
$category = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';

// Get categories from actual products (not just predefined ones)
$query = "SELECT DISTINCT category FROM facebook_products WHERE category IS NOT NULL AND category != '' ORDER BY category";
$conn = getDBConnection();
$stmt = $conn->prepare($query);
$stmt->execute();
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get Facebook products based on filters
if (!empty($search)) {
    $allProducts = searchFacebookProducts($search);
} else {
    $allProducts = getAllFacebookProducts($sortBy, $category ? $category : null);
}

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
        .new-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            background-color: #4267B2;
            color: white;
            padding: 5px 10px;
            font-size: 0.8rem;
            border-radius: 5px;
            z-index: 10;
        }
        .thumbs-up {
            position: absolute;
            bottom: 10px;
            right: 10px;
            background-color: rgba(0, 0, 0, 0.7);
            color: white;
            padding: 8px 15px;
            border-radius: 50px;
            font-size: 1.1rem;
            font-weight: bold;
            z-index: 10;
            display: flex;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .thumbs-up:hover {
            background-color: rgba(0, 0, 0, 0.9);
            transform: scale(1.05);
        }
        .thumbs-up.active {
            background-color: #4267B2;
        }
        .thumbs-up.active i {
            color: white;
        }
        .thumbs-up i {
            margin-right: 5px;
            color: #4267B2;
            font-size: 1.2rem;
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
        .filter-bar {
            background-color: #f0f2f5;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }
        .categories-container {
            background-color: #f8f9fa;
            border-radius: 8px;
            padding: 1rem;
        }
        .category-btn {
            background-color: #fff;
            color: #333;
            border: 1px solid #dee2e6;
            border-radius: 20px;
            padding: 0.5rem 1rem;
            margin-right: 0.5rem;
            margin-bottom: 0.5rem;
            transition: all 0.2s;
            text-decoration: none;
            display: inline-block;
            font-size: 0.9rem;
        }
        .category-btn:hover {
            background-color: #e9ecef;
        }
        .category-btn.active {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }
        .category-title {
            color: #444;
            font-size: 1.2rem;
            font-weight: 600;
            margin-bottom: 1rem;
            border-bottom: 1px solid #dee2e6;
            padding-bottom: 0.5rem;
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
                <h1 class="cp-title">Facebook Marketplace</h1>
                <p class="cp-subtitle">Discover premium products from our marketplace vendors. These exclusive items represent the best deals available across the digital marketplace.</p>
                
                <!-- Call to action for logged out users -->
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="../auth/login.php" class="cp-button">
                        <i class="fas fa-sign-in-alt me-2"></i> Login to List Your Products
                    </a>
                <?php else: ?>
                    <a href="facebook_products.php" class="cp-button">
                        <i class="fas fa-plus me-2"></i> Manage Your Listings
                    </a>
                <?php endif; ?>
                
                <a href="most_recommended_products.php" class="cp-button ms-2">
                    <i class="fas fa-thumbs-up me-2"></i> Most Recommended Products
                </a>
                
                <a href="trending_products.php" class="cp-button ms-2">
                    <i class="fas fa-fire me-2"></i> Trending Products
                </a>
            </div>
            
            <!-- Search and Filter Bar -->
            <div class="filter-bar mb-4">
                <form method="GET" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" class="row g-3">
                    <!-- Search -->
                    <div class="col-md-8">
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-search"></i></span>
                            <input type="text" class="form-control" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($search); ?>">
                            <button type="submit" class="btn btn-primary">Search</button>
                        </div>
                    </div>
                    
                    <!-- Sort Options -->
                    <div class="col-md-4">
                        <select class="form-select" name="sort" onchange="this.form.submit()">
                            <option value="newest" <?php echo $sortBy === 'newest' ? 'selected' : ''; ?>>Newest First</option>
                            <option value="oldest" <?php echo $sortBy === 'oldest' ? 'selected' : ''; ?>>Oldest First</option>
                            <option value="name_asc" <?php echo $sortBy === 'name_asc' ? 'selected' : ''; ?>>Name A to Z</option>
                            <option value="name_desc" <?php echo $sortBy === 'name_desc' ? 'selected' : ''; ?>>Name Z to A</option>
                            <option value="price_asc" <?php echo $sortBy === 'price_asc' ? 'selected' : ''; ?>>Price Low to High</option>
                            <option value="price_desc" <?php echo $sortBy === 'price_desc' ? 'selected' : ''; ?>>Price High to Low</option>
                        </select>
                    </div>
                </form>
            </div>
            
            <!-- Categories -->
            <div class="categories-container mb-4">
                <h5 class="category-title">Categories</h5>
                <div>
                    <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?sort=<?php echo urlencode($sortBy); ?>" class="category-btn <?php echo empty($category) ? 'active' : ''; ?>">All Categories</a>
                    
                    <?php foreach ($categories as $cat): ?>
                        <a href="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>?sort=<?php echo urlencode($sortBy); ?>&category=<?php echo urlencode($cat['category']); ?>" class="category-btn <?php echo $category === $cat['category'] ? 'active' : ''; ?>">
                            <?php echo htmlspecialchars($cat['category']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <?php if (empty($allProducts)): ?>
                <div class="text-center mt-5">
                    <div class="cp-loading"></div>
                    <p class="mt-3">No products available at the moment. Check back soon!</p>
                </div>
            <?php else: ?>
                <div class="cp-grid">
                    <?php foreach ($allProducts as $index => $product): ?>
                        <div class="cp-card">
                            <?php if ($product['is_new_to_marketplace']): ?>
                                <div class="new-badge">New to Marketplace</div>
                            <?php endif; ?>
                            
                            <?php if (isset($product['price']) && $product['price'] > 0): ?>
                                <div class="price-tag"><?php echo formatPrice($product['price']); ?></div>
                            <?php endif; ?>
                            
                            <?php if (!empty($product['product_condition'])): ?>
                                <div class="condition-badge"><?php echo htmlspecialchars($product['product_condition']); ?></div>
                            <?php endif; ?>
                            
                            <?php 
                            $hasLiked = false;
                            if (isset($_SESSION['user_id'])) {
                                $hasLiked = hasUserThumbedFacebookProduct($product['fb_product_id'], $_SESSION['user_id']);
                            }
                            ?>
                            <div class="thumbs-up <?php echo $hasLiked ? 'active' : ''; ?>" id="thumbs-<?php echo $product['fb_product_id']; ?>">
                                <i class="fas fa-thumbs-up"></i> <span class="like-count"><?php echo (int)$product['thumbs_up_count']; ?></span>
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
            
            // AJAX Like functionality
            document.querySelectorAll('.cp-card').forEach(card => {
                const productId = card.querySelector('.thumbs-up').id.split('-')[1];
                const thumbsUp = card.querySelector('.thumbs-up');
                
                thumbsUp.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Check if user is logged in
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        alert('Please log in to like products');
                        window.location.href = '<?php echo getSiteUrl('auth/login.php'); ?>';
                        return;
                    <?php endif; ?>
                    
                    // Visual feedback
                    thumbsUp.style.transform = 'scale(1.2)';
                    setTimeout(() => {
                        thumbsUp.style.transform = 'scale(1)';
                    }, 200);
                    
                    // Send AJAX request
                    fetch('like_product.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: 'fb_product_id=' + productId + '&action=toggle_thumb'
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            // Update like count
                            const likeCount = card.querySelector('.like-count');
                            likeCount.textContent = data.new_count;
                            
                            // Toggle active class
                            if (data.status === 'liked') {
                                thumbsUp.classList.add('active');
                            } else {
                                thumbsUp.classList.remove('active');
                            }
                        } else {
                            alert(data.message || 'Error processing like');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                    });
                });
            });
        });
    </script>

    <!-- Bootstrap JS with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>
</body>
</html> 