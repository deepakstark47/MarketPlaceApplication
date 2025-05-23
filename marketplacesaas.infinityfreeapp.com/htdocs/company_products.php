<?php
// Start the session
session_start();

// Include database configuration
require_once 'config/db_config.php';

// Include common functions
require_once 'includes/functions.php';

// Get company ID from URL
$companyId = isset($_GET['company_id']) ? (int)$_GET['company_id'] : 0;

// Get company information
$company = getCompanyInfo($companyId);

// If company doesn't exist, redirect to home
if (!$company) {
    header("Location: index.php");
    exit;
}

// Get all products for this company
$products = getProductsByCompany($companyId);

// Get top rated products for this company
$topRatedProducts = getTopProductsByCompany($companyId, 5);

// Get most visited products for this company
$mostVisitedProducts = getMostVisitedProductsByCompany($companyId, 5);

// Track user visit to this company if logged in
if (isset($_SESSION['user_id'])) {
    trackUserActivity($_SESSION['user_id'], $companyId, $_SERVER['REQUEST_URI']);
}

// Page title
$pageTitle = $company['company_name'] . " - Enterprise Marketplace";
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
            <div class="row">
                <div class="col-md-12">
                    <h1><?php echo htmlspecialchars($company['company_name']); ?></h1>
                    <p class="lead"><?php echo htmlspecialchars($company['description']); ?></p>
                    <a href="<?php echo htmlspecialchars($company['company_url']); ?>" class="btn btn-outline-primary mb-4" target="_blank">Visit Company Website</a>
                </div>
            </div>
            
            <!-- Top Rated Products -->
            <?php if (!empty($topRatedProducts)): ?>
            <section class="mb-5">
                <h2>Top Rated Products</h2>
                <div class="row product-grid">
                    <?php foreach ($topRatedProducts as $product): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <?php if (!empty($product['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                <div class="rating">
                                    <?php
                                    $rating = round($product['average_rating']);
                                    for ($i = 1; $i <= 5; $i++) {
                                        echo ($i <= $rating) ? '★' : '☆';
                                    }
                                    ?>
                                    <span class="rating-count">(<?php echo $product['review_count']; ?> reviews)</span>
                                </div>
                                <p class="product-price mt-2">$<?php echo number_format($product['price'], 2); ?></p>
                                <a href="product_details.php?company_id=<?php echo $companyId; ?>&product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>
            
            <!-- Most Visited Products -->
            <?php if (!empty($mostVisitedProducts)): ?>
            <section class="mb-5">
                <h2>Most Popular Products</h2>
                <div class="row product-grid">
                    <?php foreach ($mostVisitedProducts as $product): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <?php if (!empty($product['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                <p class="card-text"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                <p class="card-text">
                                    <small class="text-muted">
                                        Visits: <?php echo $product['visit_count']; ?>
                                    </small>
                                </p>
                                <p class="product-price mt-2">$<?php echo number_format($product['price'], 2); ?></p>
                                <a href="product_details.php?company_id=<?php echo $companyId; ?>&product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>
            
            <!-- All Products -->
            <section>
                <h2>All Products</h2>
                <?php if (empty($products)): ?>
                    <div class="alert alert-info">No products found for this company.</div>
                <?php else: ?>
                    <div class="row product-grid">
                        <?php foreach ($products as $product): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <?php if (!empty($product['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php endif; ?>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                    <?php if (isset($product['average_rating'])): ?>
                                    <div class="rating">
                                        <?php
                                        $rating = round($product['average_rating']);
                                        for ($i = 1; $i <= 5; $i++) {
                                            echo ($i <= $rating) ? '★' : '☆';
                                        }
                                        ?>
                                        <span class="rating-count">(<?php echo $product['review_count']; ?> reviews)</span>
                                    </div>
                                    <?php endif; ?>
                                    <p class="product-price mt-2">$<?php echo number_format($product['price'], 2); ?></p>
                                    <a href="product_details.php?company_id=<?php echo $companyId; ?>&product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary">View Details</a>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 