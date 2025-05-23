<?php
require_once '../user_service.php';
require_once '../product_service.php';
require_once '../includes/tracking_helper.php';

$userService = new UserService();
$productService = new ProductService();
$isLoggedIn = $userService->isLoggedIn();
$currentUser = $isLoggedIn ? $userService->getCurrentUser() : null;

// Get product ID from URL
$productId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$product = $productService->getProductById($productId);

if (!$product) {
    header('Location: ../products.php');
    exit();
}

// Track product visit with the new tracking system
$user_id = $isLoggedIn ? $currentUser['user_id'] : null;
trackPageVisit($user_id, $_SERVER['REQUEST_URI'], 'Product: ' . $product['name'], $productId);

// Also track the visit with the product service's tracking system
$productService->trackProductVisit($productId, $user_id);

// Get product reviews
$reviews = $productService->getProductReviews($productId);
$rating = $productService->getProductAverageRating($productId);

// Handle review submission
$reviewError = '';
$reviewSuccess = '';
if ($isLoggedIn && $_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_review'])) {
    $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
    $reviewText = isset($_POST['review_text']) ? trim($_POST['review_text']) : '';
    
    if ($rating < 1 || $rating > 5) {
        $reviewError = 'Please select a valid rating.';
    } elseif (empty($reviewText)) {
        $reviewError = 'Please enter your review text.';
    } else {
        if ($productService->addReview($productId, $currentUser['user_id'], $rating, $reviewText)) {
            $reviewSuccess = 'Your review has been submitted successfully.';
            // Refresh reviews
            $reviews = $productService->getProductReviews($productId);
            $rating = $productService->getProductAverageRating($productId);
        } else {
            $reviewError = 'Failed to submit review. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($product['name']); ?> - DataSphere Solutions</title>
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        .product-detail {
            margin-top: 30px;
            margin-bottom: 50px;
        }
        .product-header {
            display: flex;
            gap: 30px;
            margin-bottom: 40px;
        }
        .product-image {
            flex: 1;
            min-width: 300px;
            height: 400px;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            border-radius: 8px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        .product-info {
            flex: 2;
        }
        .product-title {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 20px;
        }
        .product-price {
            font-size: 1.8rem;
            color: var(--secondary-color);
            margin-bottom: 20px;
        }
        .product-rating {
            margin-bottom: 20px;
        }
        .product-rating .stars {
            color: #ffc107;
            margin-right: 10px;
        }
        .product-description {
            margin-bottom: 30px;
            line-height: 1.6;
        }
        .reviews-section {
            margin-top: 50px;
        }
        .review-form {
            background-color: #f9f9f9;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .review-form h3 {
            margin-top: 0;
            margin-bottom: 20px;
        }
        .rating-input {
            margin-bottom: 20px;
        }
        .rating-input label {
            margin-right: 10px;
        }
        .review-list {
            margin-top: 30px;
        }
        .review-card {
            background-color: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.05);
        }
        .review-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
        }
        .review-author {
            font-weight: bold;
            color: var(--primary-color);
        }
        .review-rating {
            color: #ffc107;
        }
        .review-date {
            color: #666;
            font-size: 0.9rem;
        }
        .review-text {
            line-height: 1.6;
        }
        .error-message {
            color: #dc3545;
            margin-bottom: 15px;
        }
        .success-message {
            color: #28a745;
            margin-bottom: 15px;
        }
        @media (max-width: 768px) {
            .product-header {
                flex-direction: column;
            }
            .product-image {
                height: 300px;
            }
        }
    </style>
</head>
<body>
    <?php include '../navbar.php'; ?>
    
    <main class="container product-detail">
        <div class="product-header">
            <div class="product-image" style="background-image: url('<?php echo htmlspecialchars($product['image_url']); ?>');"></div>
            <div class="product-info">
                <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
                <div class="product-price">$<?php echo number_format($product['price'], 2); ?></div>
                <div class="product-rating">
                    <span class="stars">
                        <?php
                        $stars = round($rating['average_rating']);
                        for ($i = 1; $i <= 5; $i++):
                            if ($i <= $stars):
                        ?>
                            <i class="fas fa-star"></i>
                        <?php else: ?>
                            <i class="far fa-star"></i>
                        <?php endif; endfor; ?>
                    </span>
                    <span>(<?php echo $rating['review_count']; ?> reviews)</span>
                </div>
                <div class="product-description">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </div>
                <a href="../contact_sales.php?product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary">Contact Sales</a>
            </div>
        </div>

        <div class="reviews-section">
            <h2>Customer Reviews</h2>
            
            <?php if ($isLoggedIn): ?>
                <div class="review-form">
                    <h3>Write a Review</h3>
                    <?php if ($reviewError): ?>
                        <div class="error-message"><?php echo $reviewError; ?></div>
                    <?php endif; ?>
                    <?php if ($reviewSuccess): ?>
                        <div class="success-message"><?php echo $reviewSuccess; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="rating-input">
                            <label>Rating:</label>
                            <select name="rating" required>
                                <option value="">Select a rating</option>
                                <option value="5">5 Stars</option>
                                <option value="4">4 Stars</option>
                                <option value="3">3 Stars</option>
                                <option value="2">2 Stars</option>
                                <option value="1">1 Star</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="review_text">Your Review:</label>
                            <textarea id="review_text" name="review_text" rows="4" required></textarea>
                        </div>
                        <button type="submit" name="submit_review" class="btn">Submit Review</button>
                    </form>
                </div>
            <?php else: ?>
                <p>Please <a href="../login.php">login</a> to write a review.</p>
            <?php endif; ?>

            <div class="review-list">
                <?php if (empty($reviews)): ?>
                    <p>No reviews yet. Be the first to review this product!</p>
                <?php else: ?>
                    <?php foreach ($reviews as $review): ?>
                        <div class="review-card">
                            <div class="review-header">
                                <div class="review-author"><?php echo htmlspecialchars($review['username']); ?></div>
                                <div class="review-rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <?php if ($i <= $review['rating']): ?>
                                            <i class="fas fa-star"></i>
                                        <?php else: ?>
                                            <i class="far fa-star"></i>
                                        <?php endif; ?>
                                    <?php endfor; ?>
                                </div>
                            </div>
                            <div class="review-date">
                                <?php echo date('F j, Y', strtotime($review['created_at'])); ?>
                            </div>
                            <div class="review-text">
                                <?php echo nl2br(htmlspecialchars($review['review_text'])); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>
    
    <?php include '../footer.php'; ?>
</body>
</html>
 