<?php
// Start the session
session_start();

// Include database configuration
require_once 'config/db_config.php';

// Include common functions
require_once 'includes/functions.php';

// Include tracking helper
require_once 'includes/tracking_helper.php';

// Get parameters from URL
$companyId = isset($_GET['company_id']) ? (int)$_GET['company_id'] : 0;
$productId = isset($_GET['product_id']) ? (int)$_GET['product_id'] : 0;

// Debug info - remove in production
error_log("Accessing product details: Company ID = $companyId, Product ID = $productId");

try {
    // Get product details
    $product = getProductById($productId, $companyId);
    
    // Debug info - remove in production
    if (!$product) {
        error_log("No product found for Company ID = $companyId, Product ID = $productId");
    } else {
        error_log("Product found: " . $product['name']);
    }
    
    // If product doesn't exist, redirect to company products page
    if (!$product) {
        header("Location: company_products.php?company_id=$companyId");
        exit;
    }
    
    // Get reviews for this product
    $reviews = getProductReviews($productId, $companyId);
    
    // Calculate average rating
    $averageRating = $product['average_rating'] ?? 0;
    $reviewCount = count($reviews);
    
    // Track product visit with new tracking system
    $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    trackPageVisit($userId, $_SERVER['REQUEST_URI'], 'Product: ' . $product['name'], $productId, $companyId);
    
    // Use original tracking for backward compatibility
    trackProductVisit($userId, $productId, $companyId);
} catch (Exception $e) {
    // Log the error
    error_log("Error in product_details.php: " . $e->getMessage());
    
    // Redirect to home page with error message
    header("Location: index.php?error=product_not_found");
    exit;
}

// Initialize variables for review form
$userRating = 0;
$userReviewText = '';
$reviewSuccess = false;
$reviewError = '';

// Check if user has already reviewed this product
if ($userId) {
    foreach ($reviews as $review) {
        if ($review['user_id'] == $userId) {
            $userRating = $review['rating'];
            $userReviewText = $review['review_text'];
            break;
        }
    }
}

// Handle review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    if (!$userId) {
        $reviewError = 'You must be logged in to submit a review.';
    } else {
        $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
        $reviewText = isset($_POST['review_text']) ? trim($_POST['review_text']) : '';
        
        if ($rating < 1 || $rating > 5) {
            $reviewError = 'Please select a rating between 1 and 5 stars.';
        } elseif (empty($reviewText)) {
            $reviewError = 'Please enter a review comment.';
        } else {
            // Add or update the review
            if (addReview($userId, $productId, $companyId, $rating, $reviewText)) {
                $reviewSuccess = true;
                $userRating = $rating;
                $userReviewText = $reviewText;
                
                // Refresh reviews list
                $reviews = getProductReviews($productId, $companyId);
                
                // Recalculate average rating
                $totalRating = 0;
                foreach ($reviews as $review) {
                    $totalRating += $review['rating'];
                }
                $averageRating = $reviews ? ($totalRating / count($reviews)) : 0;
                $reviewCount = count($reviews);
            } else {
                $reviewError = 'An error occurred while submitting your review. Please try again.';
            }
        }
    }
}

// Page title
$pageTitle = $product['name'] . " - " . $product['company_name'] . " - Enterprise Marketplace";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?php echo getSiteUrl('css/premium-theme.css'); ?>" rel="stylesheet">
    <!-- Remove or comment out old CSS links if present -->
    <!-- <link href="<?php echo getSiteUrl('css/marketplace.css'); ?>" rel="stylesheet"> -->
    <!-- <link href="<?php echo getSiteUrl('css/marketplace-enhanced.css'); ?>" rel="stylesheet"> -->
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/navbar.php'; ?>

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="card p-4 mb-4">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                    <li class="breadcrumb-item"><a href="company_products.php?company_id=<?php echo $companyId; ?>"><?php echo htmlspecialchars($product['company_name']); ?></a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($product['name']); ?></li>
                </ol>
            </nav>
            
            <div class="row mb-5">
                <!-- Product Image -->
                <div class="col-md-5">
                    <?php if (!empty($product['image_url'])): ?>
                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>" class="product-image img-fluid">
                    <?php else: ?>
                    <div class="bg-light text-center p-5 rounded">
                        <span class="text-muted">No image available</span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <!-- Product Details -->
                <div class="col-md-7">
                    <div class="product-details">
                        <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                        
                        <div class="mb-3">
                            <span class="company-badge"><?php echo htmlspecialchars($product['company_name']); ?></span>
                            <?php if (isset($product['category']) && !empty($product['category'])): ?>
                            <span class="company-badge"><?php echo htmlspecialchars($product['category']); ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <?php if ($reviewCount > 0): ?>
                        <div class="rating mb-3">
                            <?php
                            $rating = round($averageRating);
                            for ($i = 1; $i <= 5; $i++) {
                                echo ($i <= $rating) ? '★' : '☆';
                            }
                            ?>
                            <span class="rating-count"><?php echo number_format($averageRating, 1); ?> (<?php echo $reviewCount; ?> reviews)</span>
                        </div>
                        <?php endif; ?>
                        
                        <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                        
                        <div class="mb-4">
                            <h5>Description</h5>
                            <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex">
                            <a href="contact_sales.php?company_id=<?php echo $companyId; ?>&product_id=<?php echo $productId; ?>" class="btn btn-primary">Contact Sales</a>
                            <a href="<?php echo htmlspecialchars($product['company_url']); ?>" class="btn btn-outline-secondary" target="_blank">Visit Company Website</a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Review Section -->
            <div class="row mb-5">
                <div class="col-md-12">
                    <h2>Customer Reviews</h2>
                    
                    <!-- Review Form -->
                    <div class="review-form">
                        <?php if ($reviewSuccess): ?>
                        <div class="alert alert-success">Your review has been submitted successfully!</div>
                        <?php endif; ?>
                        
                        <?php if (!empty($reviewError)): ?>
                        <div class="alert alert-danger"><?php echo $reviewError; ?></div>
                        <?php endif; ?>
                        
                        <?php if (!isset($_SESSION['user_id'])): ?>
                        <div class="alert alert-info">
                            Please <a href="auth/login.php">login</a> to submit a review.
                        </div>
                        <?php else: ?>
                        <form method="post" action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
                            <h4><?php echo $userRating > 0 ? 'Update Your Review' : 'Write a Review'; ?></h4>
                            
                            <div class="mb-3">
                                <label for="rating" class="form-label">Rating</label>
                                <div>
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="rating" id="rating<?php echo $i; ?>" value="<?php echo $i; ?>" <?php echo ($userRating === $i) ? 'checked' : ''; ?> required>
                                        <label class="form-check-label" for="rating<?php echo $i; ?>"><?php echo $i; ?> ★</label>
                                    </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="review_text" class="form-label">Your Review</label>
                                <textarea class="form-control" id="review_text" name="review_text" rows="4" required><?php echo htmlspecialchars($userReviewText); ?></textarea>
                            </div>
                            
                            <button type="submit" name="submit_review" class="btn btn-primary"><?php echo $userRating > 0 ? 'Update Review' : 'Submit Review'; ?></button>
                        </form>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Review List -->
                    <div class="mt-4">
                        <h4>All Reviews (<?php echo $reviewCount; ?>)</h4>
                        
                        <?php if (empty($reviews)): ?>
                        <div class="alert alert-info">No reviews yet. Be the first to review this product!</div>
                        <?php else: ?>
                            <?php foreach ($reviews as $review): ?>
                            <div class="review-item">
                                <div class="review-author">
                                    <?php 
                                    if (!empty($review['first_name']) && !empty($review['last_name'])) {
                                        echo htmlspecialchars($review['first_name'] . ' ' . $review['last_name']);
                                    } else {
                                        echo htmlspecialchars($review['username']);
                                    }
                                    ?>
                                </div>
                                
                                <div class="review-rating">
                                    <?php
                                    for ($i = 1; $i <= 5; $i++) {
                                        echo ($i <= $review['rating']) ? '★' : '☆';
                                    }
                                    ?>
                                </div>
                                
                                <div class="review-date">
                                    <?php echo date('F j, Y', strtotime($review['created_at'])); ?>
                                    <?php if ($review['created_at'] !== $review['updated_at']): ?>
                                    (Updated: <?php echo date('F j, Y', strtotime($review['updated_at'])); ?>)
                                    <?php endif; ?>
                                </div>
                                
                                <div class="review-text">
                                    <?php echo nl2br(htmlspecialchars($review['review_text'])); ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 