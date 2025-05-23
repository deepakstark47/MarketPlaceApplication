<?php
// Start the session
session_start();

// Include database configuration
require_once 'config/db_config.php';

// Include common functions
require_once 'includes/functions.php';

// Get top products (limit 10 for each category)
$topRatedProducts = getTopProducts(10);
$mostVisitedProducts = getTopVisitedProducts(10);
$newestProducts = getNewestProducts(10);
$trendingProducts = getFastestGrowingProducts(10);
$mostRecommendedProducts = getMostRecommendedProducts(10);

// Page title
$pageTitle = "Top Products - Enterprise Marketplace";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo getSiteUrl('css/premium-theme.css'); ?>" rel="stylesheet">
    <style>
        .rating { color: #ffc107; }
        .product-price { font-weight: bold; color: #0066cc; font-size: 1.2rem; }
        .company-badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            background-color: #f0f0f0;
            border-radius: 3px;
            color: #333;
            font-size: 0.8rem;
        }
        .card-img-top {
            height: 180px;
            object-fit: cover;
        }
        .badge-trending {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #ff6b6b;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8rem;
        }
        .badge-recommended {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: #4B9CD3;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 0.8rem;
        }
        .position-relative {
            position: relative;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/navbar.php'; ?>

    <!-- Main Content -->
    <div class="container mt-4">
        <div class="card p-4 mb-4">
            <h1>Top Products</h1>
            <p class="lead">Discover the best products across all our partner companies.</p>
            
            <!-- Nav tabs for different top product categories -->
            <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="most-visited-tab" data-bs-toggle="tab" data-bs-target="#most-visited" type="button" role="tab" aria-controls="most-visited" aria-selected="true">Most Visited</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="top-rated-tab" data-bs-toggle="tab" data-bs-target="#top-rated" type="button" role="tab" aria-controls="top-rated" aria-selected="false">Top Rated</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="newest-tab" data-bs-toggle="tab" data-bs-target="#newest" type="button" role="tab" aria-controls="newest" aria-selected="false">Newest</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="trending-tab" data-bs-toggle="tab" data-bs-target="#trending" type="button" role="tab" aria-controls="trending" aria-selected="false">Trending</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="recommended-tab" data-bs-toggle="tab" data-bs-target="#recommended" type="button" role="tab" aria-controls="recommended" aria-selected="false">Most Recommended</button>
                </li>
            </ul>
            
            <!-- Tab content -->
            <div class="tab-content" id="myTabContent">
                <!-- Most Visited Products -->
                <div class="tab-pane fade show active" id="most-visited" role="tabpanel" aria-labelledby="most-visited-tab">
                    <h2 class="mb-3">Most Visited Products</h2>
                    <p>These products have received the most visits from our customers, showcasing their popularity across all partner companies.</p>
                    
                    <?php if (empty($mostVisitedProducts)): ?>
                        <div class="alert alert-info">No visited products found.</div>
                    <?php else: ?>
                        <div class="row product-grid">
                            <?php foreach ($mostVisitedProducts as $index => $product): ?>
                            <div class="col-md-4 mb-4">
                                <div class="card h-100 position-relative">
                                    <?php if ($index < 3): ?>
                                    <span class="badge-trending">
                                        <i class="fas fa-trophy"></i> 
                                        <?php echo ($index === 0) ? '1st' : (($index === 1) ? '2nd' : '3rd'); ?> Most Popular
                                    </span>
                                    <?php endif; ?>
                                    <?php if (!empty($product['image_url'])): ?>
                                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <?php endif; ?>
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                        <p class="card-text"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                        <p class="card-text">
                                            <strong>Visits:</strong> <?php echo $product['visit_count']; ?>
                                        </p>
                                        <p class="product-price mt-2">$<?php echo number_format($product['price'], 2); ?></p>
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <span class="company-badge"><?php echo htmlspecialchars($product['company_name']); ?></span>
                                            <a href="product_details.php?company_id=<?php echo $product['company_id']; ?>&product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Top Rated Products -->
                <div class="tab-pane fade" id="top-rated" role="tabpanel" aria-labelledby="top-rated-tab">
                    <h2 class="mb-3">Top Rated Products</h2>
                    <p>Our customers love these products! Check out our highest-rated solutions based on customer reviews and feedback.</p>
                    
                    <?php if (empty($topRatedProducts)): ?>
                        <div class="alert alert-info">No rated products found.</div>
                    <?php else: ?>
                        <div class="row product-grid">
                            <?php foreach ($topRatedProducts as $index => $product): ?>
                            <div class="col-md-4 mb-4">
                                <div class="card h-100 position-relative">
                                    <?php if ($index < 3): ?>
                                    <span class="badge-trending" style="background-color: #ffaa00;">
                                        <i class="fas fa-star"></i> 
                                        <?php echo ($index === 0) ? 'Top' : (($index === 1) ? '2nd Best' : '3rd Best'); ?> Rated
                                    </span>
                                    <?php endif; ?>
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
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <span class="company-badge"><?php echo htmlspecialchars($product['company_name']); ?></span>
                                            <a href="product_details.php?company_id=<?php echo $product['company_id']; ?>&product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Newest Products -->
                <div class="tab-pane fade" id="newest" role="tabpanel" aria-labelledby="newest-tab">
                    <h2 class="mb-3">Newest Products</h2>
                    <p>Stay ahead of the curve with our latest product offerings. These recently added solutions showcase our partners' commitment to innovation.</p>
                    
                    <?php if (empty($newestProducts)): ?>
                        <div class="alert alert-info">No products found.</div>
                    <?php else: ?>
                        <div class="row product-grid">
                            <?php foreach ($newestProducts as $index => $product): ?>
                            <div class="col-md-4 mb-4">
                                <div class="card h-100 position-relative">
                                    <?php if ($index < 3): ?>
                                    <span class="badge-trending" style="background-color: #28a745;">
                                        <i class="fas fa-bolt"></i> New
                                    </span>
                                    <?php endif; ?>
                                    <?php if (!empty($product['image_url'])): ?>
                                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <?php endif; ?>
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                        <p class="card-text"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                        <p class="card-text">
                                            <small class="text-muted">
                                                Added: <?php echo date('M d, Y', strtotime($product['created_at'])); ?>
                                            </small>
                                        </p>
                                        <p class="product-price mt-2">$<?php echo number_format($product['price'], 2); ?></p>
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <span class="company-badge"><?php echo htmlspecialchars($product['company_name']); ?></span>
                                            <a href="product_details.php?company_id=<?php echo $product['company_id']; ?>&product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Trending Products -->
                <div class="tab-pane fade" id="trending" role="tabpanel" aria-labelledby="trending-tab">
                    <h2 class="mb-3">Trending Products</h2>
                    <p>These products have shown significant growth in popularity over the last 30 days. Don't miss out on these trending solutions!</p>
                    
                    <?php if (empty($trendingProducts)): ?>
                        <div class="alert alert-info">No trending products found.</div>
                    <?php else: ?>
                        <div class="row product-grid">
                            <?php foreach ($trendingProducts as $index => $product): ?>
                            <div class="col-md-4 mb-4">
                                <div class="card h-100 position-relative">
                                    <?php if ($index < 3): ?>
                                    <span class="badge-trending" style="background-color: #6f42c1;">
                                        <i class="fas fa-chart-line"></i> 
                                        <?php echo ($index === 0) ? 'Top' : (($index === 1) ? '2nd' : '3rd'); ?> Trending
                                    </span>
                                    <?php endif; ?>
                                    <?php if (!empty($product['image_url'])): ?>
                                    <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                    <?php endif; ?>
                                    <div class="card-body">
                                        <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                        <p class="card-text"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span><i class="fas fa-chart-line"></i> <?php echo $product['recent_visits']; ?> visits in 30 days</span>
                                            <?php if (isset($product['growth_percentage'])): ?>
                                            <span><i class="fas fa-percentage"></i> <?php echo round($product['growth_percentage']); ?>% growth</span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="product-price mt-2">$<?php echo number_format($product['price'], 2); ?></p>
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <span class="company-badge"><?php echo htmlspecialchars($product['company_name']); ?></span>
                                            <a href="product_details.php?company_id=<?php echo $product['company_id']; ?>&product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- Most Recommended Products -->
                <div class="tab-pane fade" id="recommended" role="tabpanel" aria-labelledby="recommended-tab">
                    <h2 class="mb-3">Most Recommended Products</h2>
                    <p>These products have received exceptional reviews and frequent visits from our customers, making them our most highly recommended solutions.</p>
                    
                    <?php if (empty($mostRecommendedProducts)): ?>
                        <div class="alert alert-info">No recommended products found.</div>
                    <?php else: ?>
                        <div class="row product-grid">
                            <?php foreach ($mostRecommendedProducts as $index => $product): ?>
                            <div class="col-md-4 mb-4">
                                <div class="card h-100 position-relative">
                                    <?php if ($index < 3): ?>
                                    <span class="badge-recommended">
                                        <i class="fas fa-thumbs-up"></i> 
                                        <?php echo ($index === 0) ? 'Most' : (($index === 1) ? 'Highly' : 'Recommended'); ?>
                                    </span>
                                    <?php endif; ?>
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
                                        <div class="d-flex justify-content-between">
                                            <span><i class="fas fa-eye"></i> <?php echo $product['total_visits']; ?> visits</span>
                                            <?php if (isset($product['recommendation_score'])): ?>
                                            <span title="Our recommendation score is based on ratings and popularity"><i class="fas fa-award"></i> Score: <?php echo round($product['recommendation_score']); ?></span>
                                            <?php endif; ?>
                                        </div>
                                        <p class="product-price mt-2">$<?php echo number_format($product['price'], 2); ?></p>
                                        <div class="d-flex justify-content-between align-items-center mt-3">
                                            <span class="company-badge"><?php echo htmlspecialchars($product['company_name']); ?></span>
                                            <a href="product_details.php?company_id=<?php echo $product['company_id']; ?>&product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</body>
</html> 