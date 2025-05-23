<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Start the session
session_start();

// Include database configuration
require_once '../config/db_config.php';

// Include common functions
require_once '../includes/functions.php';
require_once '../includes/helpers.php';

// Get the product ID from the URL
$fbProductId = $_GET['fb_product_id'] ?? 0;

// If no product ID provided, redirect to marketplace
if (!$fbProductId) {
    header("Location: facebook_public_listings.php");
    exit;
}

// Retrieve the product details
$product = getFacebookProductById($fbProductId);

// If product not found, redirect to marketplace
if (!$product) {
    header("Location: facebook_public_listings.php");
    exit;
}

// Page title based on product name
$pageTitle = htmlspecialchars($product['product_title']) . " - Facebook Marketplace";

// Record this product view for trending metrics
recordFacebookProductView($fbProductId);

// Initialize variables for review form
$reviewRating = '';
$reviewText = '';
$reviewErrors = [];
$reviewSuccess = false;

// Check if user has already given thumbs up
$hasThumbedUp = false;
if (isset($_SESSION['user_id'])) {
    $hasThumbedUp = hasUserThumbedFacebookProduct($fbProductId, $_SESSION['user_id']);
}

// Process review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        $reviewErrors[] = "You must be logged in to post a review.";
    } else {
        // Validate review inputs
        $reviewRating = $_POST['rating'] ?? '';
        $reviewText = trim($_POST['review_text'] ?? '');
        
        if (empty($reviewRating)) {
            $reviewErrors[] = "Please select a rating.";
        }
        
        if (empty($reviewText)) {
            $reviewErrors[] = "Please enter a review.";
        }
        
        // If no errors, add the review
        if (empty($reviewErrors)) {
            $userId = $_SESSION['user_id'];
            
            if (addFacebookProductReview($fbProductId, $userId, $reviewRating, $reviewText)) {
                $reviewSuccess = true;
                $reviewRating = '';
                $reviewText = '';
                
                // Refresh product details to update average rating
                $product = getFacebookProductById($fbProductId);
            } else {
                $reviewErrors[] = "Failed to add review. Please try again later.";
            }
        }
    }
}

// Process thumbs up toggle
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_thumb'])) {
    // Check if user is logged in
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['error'] = "You must be logged in to like a product.";
    } else {
        $userId = $_SESSION['user_id'];
        
        if (toggleFacebookProductThumb($fbProductId, $userId)) {
            // Refresh product details to update thumbs up count
            $product = getFacebookProductById($fbProductId);
            $hasThumbedUp = hasUserThumbedFacebookProduct($fbProductId, $userId);
        } else {
            $_SESSION['error'] = "Failed to update like status. Please try again later.";
        }
    }
}

// Get reviews for this product
$reviews = getFacebookProductReviews($fbProductId);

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
    <!-- Custom CSS for general site -->
    <link href="<?php echo getSiteUrl('css/premium-theme.css'); ?>" rel="stylesheet">
    <style>
        .product-image {
            border-radius: 8px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
            max-height: 500px;
            object-fit: contain;
        }
        .rating-stars {
            color: #FFD700;
            font-size: 1.2rem;
        }
        .review-card {
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 1rem;
            transition: transform 0.2s;
        }
        .review-card:hover {
            transform: translateY(-3px);
        }
        .product-meta {
            display: inline-block;
            margin-right: 1rem;
            margin-bottom: 0.5rem;
            padding: 0.3rem 0.8rem;
            border-radius: 50px;
            font-size: 0.9rem;
            background-color: #f8f9fa;
        }
        .thumbs-button {
            background-color: #4267B2;
            color: white;
            border: none;
            border-radius: 50px;
            padding: 0.5rem 1.2rem;
            font-size: 1rem;
            transition: all 0.3s;
        }
        .thumbs-button:hover {
            background-color: #365899;
            transform: scale(1.05);
        }
        .thumbs-button.active {
            background-color: #365899;
        }
        .category-badge {
            display: inline-block;
            background-color: #f0f2f5;
            color: #444;
            padding: 0.3rem 0.8rem;
            border-radius: 3px;
            font-size: 0.9rem;
            margin-right: 0.5rem;
        }
        .product-price {
            font-size: 1.5rem;
            font-weight: bold;
            color: #4267B2;
        }
        .condition-badge {
            display: inline-block;
            background-color: #e4e6eb;
            color: #333;
            padding: 0.3rem 0.8rem;
            border-radius: 3px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include '../includes/navbar.php'; ?>

    <!-- Main Content -->
    <div class="container mt-5">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php echo getSiteUrl(); ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="facebook_public_listings.php">Facebook Marketplace</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($product['product_title']); ?></li>
            </ol>
        </nav>
        
        <!-- Product Details -->
        <div class="row g-4 mb-5">
            <!-- Product Image -->
            <div class="col-md-6">
                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['product_title']); ?>" class="img-fluid product-image">
            </div>
            
            <!-- Product Info -->
            <div class="col-md-6">
                <h1 class="mb-3"><?php echo htmlspecialchars($product['product_title']); ?></h1>
                
                <?php if ($product['is_new_to_marketplace']): ?>
                    <div class="badge bg-warning text-dark mb-3">New to Marketplace</div>
                <?php endif; ?>
                
                <div class="mb-3">
                    <?php if (!empty($product['category'])): ?>
                        <span class="category-badge">
                            <i class="fas fa-tag me-1"></i><?php echo htmlspecialchars($product['category']); ?>
                        </span>
                    <?php endif; ?>
                    
                    <?php if (!empty($product['product_condition'])): ?>
                        <span class="condition-badge">
                            <i class="fas fa-info-circle me-1"></i><?php echo htmlspecialchars($product['product_condition']); ?>
                        </span>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($product['price'])): ?>
                    <div class="product-price mb-3">
                        <?php echo formatPrice($product['price']); ?>
                    </div>
                <?php endif; ?>
                
                <!-- Thumbs Up Button -->
                <div class="mb-4">
                    <form method="post">
                        <input type="hidden" name="toggle_thumb" value="1">
                        <button type="submit" class="thumbs-button <?php echo $hasThumbedUp ? 'active' : ''; ?>">
                            <i class="fas fa-thumbs-up me-2"></i> 
                            <?php echo $hasThumbedUp ? 'Liked' : 'Like'; ?> 
                            <span class="ms-1">(<?php echo (int)$product['thumbs_up_count']; ?>)</span>
                        </button>
                    </form>
                    
                    <?php if (isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger mt-2">
                            <?php 
                            echo $_SESSION['error']; 
                            unset($_SESSION['error']);
                            ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Product Description -->
                <div class="mb-4">
                    <h5>Description</h5>
                    <p><?php echo nl2br(htmlspecialchars($product['product_description'])); ?></p>
                </div>
                
                <!-- Product Meta -->
                <div class="mb-4">
                    <div class="product-meta">
                        <i class="fas fa-user me-1"></i> 
                        <?php echo htmlspecialchars($product['username']); ?>
                    </div>
                    
                    <div class="product-meta">
                        <i class="far fa-calendar-alt me-1"></i> 
                        Posted: <?php echo formatDate($product['created_at']); ?>
                    </div>
                    
                    <div class="product-meta">
                        <i class="fas fa-star me-1"></i> 
                        Rating: <?php echo isset($product['avg_rating']) ? number_format((float)$product['avg_rating'], 1) : 'No ratings yet'; ?>
                    </div>
                </div>
                
                <!-- Call to Action -->
                <div>
                    <a href="<?php echo htmlspecialchars($product['product_url']); ?>" target="_blank" class="btn btn-primary btn-lg">
                        <i class="fab fa-facebook me-2"></i> View on Facebook
                    </a>
                    
                    <a href="facebook_public_listings.php" class="btn btn-outline-secondary btn-lg ms-2">
                        <i class="fas fa-arrow-left me-2"></i> Back to Listings
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Reviews Section -->
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <div class="card shadow-sm mb-5">
                    <div class="card-header bg-white">
                        <h3 class="mb-0">Reviews & Ratings</h3>
                    </div>
                    <div class="card-body">
                        <!-- Add Review Form -->
                        <div class="mb-4">
                            <h5>Write a Review</h5>
                            
                            <?php if (!isset($_SESSION['user_id'])): ?>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i> 
                                    Please <a href="<?php echo getSiteUrl('auth/login.php'); ?>">log in</a> to leave a review.
                                </div>
                            <?php else: ?>
                                <!-- Review Success Message -->
                                <?php if ($reviewSuccess): ?>
                                    <div class="alert alert-success mb-3">
                                        <i class="fas fa-check-circle me-2"></i> 
                                        Your review has been submitted successfully!
                                    </div>
                                <?php endif; ?>
                                
                                <!-- Review Error Messages -->
                                <?php if (!empty($reviewErrors)): ?>
                                    <div class="alert alert-danger mb-3">
                                        <ul class="mb-0">
                                            <?php foreach ($reviewErrors as $error): ?>
                                                <li><?php echo htmlspecialchars($error); ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endif; ?>
                                
                                <form method="post" class="review-form">
                                    <!-- Rating Input -->
                                    <div class="mb-3">
                                        <label class="form-label">Your Rating</label>
                                        <div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="rating" id="rating1" value="1" <?php echo $reviewRating === '1' ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="rating1">1</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="rating" id="rating2" value="2" <?php echo $reviewRating === '2' ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="rating2">2</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="rating" id="rating3" value="3" <?php echo $reviewRating === '3' ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="rating3">3</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="rating" id="rating4" value="4" <?php echo $reviewRating === '4' ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="rating4">4</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="rating" id="rating5" value="5" <?php echo $reviewRating === '5' ? 'checked' : ''; ?>>
                                                <label class="form-check-label" for="rating5">5</label>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Review Text -->
                                    <div class="mb-3">
                                        <label for="review_text" class="form-label">Your Review</label>
                                        <textarea id="review_text" name="review_text" class="form-control" rows="4" placeholder="Share your experience with this product"><?php echo htmlspecialchars($reviewText); ?></textarea>
                                    </div>
                                    
                                    <!-- Submit Button -->
                                    <button type="submit" name="submit_review" class="btn btn-primary">Submit Review</button>
                                </form>
                            <?php endif; ?>
                        </div>
                        
                        <!-- Display Reviews -->
                        <hr>
                        <h5 class="mb-3">Customer Reviews (<?php echo count($reviews); ?>)</h5>
                        
                        <?php if (empty($reviews)): ?>
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle me-2"></i> 
                                No reviews yet. Be the first to review this product!
                            </div>
                        <?php else: ?>
                            <?php foreach ($reviews as $review): ?>
                                <div class="card review-card mb-3">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div>
                                                <strong><?php echo htmlspecialchars($review['username']); ?></strong>
                                                <span class="ms-3 text-muted small">
                                                    <i class="far fa-calendar-alt me-1"></i> 
                                                    <?php echo formatDate($review['created_at']); ?>
                                                </span>
                                            </div>
                                            <div class="rating-stars">
                                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                                    <?php if ($i <= $review['rating']): ?>
                                                        <i class="fas fa-star"></i>
                                                    <?php else: ?>
                                                        <i class="far fa-star"></i>
                                                    <?php endif; ?>
                                                <?php endfor; ?>
                                            </div>
                                        </div>
                                        <p class="card-text"><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Rating star animation
            const stars = document.querySelectorAll('.rating-stars i');
            stars.forEach(star => {
                star.addEventListener('mouseover', function() {
                    this.classList.add('fa-beat');
                });
                star.addEventListener('mouseout', function() {
                    this.classList.remove('fa-beat');
                });
            });
        });
    </script>
    
    <!-- Footer -->
    <?php include '../includes/footer.php'; ?>
</body>
</html> 