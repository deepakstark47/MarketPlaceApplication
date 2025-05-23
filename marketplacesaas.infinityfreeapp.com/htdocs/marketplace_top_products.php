<?php
// Start the session
session_start();

// Include database configuration
require_once 'config/db_config.php';

// Include common functions
require_once 'includes/functions.php';

// Get top 5 products for each category
$mostVisited = getTopVisitedProducts(5);
$topRated = getTopProducts(5);
$newestProducts = getNewestProducts(5);
$trendingProducts = getFastestGrowingProducts(5);
$mostRecommendedProducts = getMostRecommendedProducts(5);

// Get all categories for filtering products
$categories = getAllCategories();

// Get all companies for filtering
$companies = getAllCompanies();

// Page title
$pageTitle = "Top 5 Products Showcase - Enterprise Marketplace";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?php echo getSiteUrl('css/premium-theme.css'); ?>" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
        .section-header {
            position: relative;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            color: #333;
        }
        .section-header:after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: #0066cc;
        }
        .product-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            height: 100%;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .card-img-top {
            height: 180px;
            object-fit: cover;
        }
        .nav-category {
            background-color: #f8f9fa;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 2rem;
        }
        .badge-rank {
            position: absolute;
            top: 10px;
            left: 10px;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background-color: #0066cc;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
        .badge-category {
            position: absolute;
            top: 10px;
            right: 10px;
            padding: 5px 10px;
            background-color: #ff6b6b;
            color: white;
            border-radius: 5px;
            font-size: 0.8rem;
        }
        .section-divider {
            margin: 3rem 0;
            border-top: 1px solid #eee;
        }
        .product-section {
            margin-bottom: 4rem;
        }
        .product-section:last-child {
            margin-bottom: 0;
        }
        .position-relative {
            position: relative;
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <?php include 'includes/navbar.php'; ?>

    <!-- Header -->
    <div class="container mt-4">
        <div class="card p-4 mb-4">
            <h1>Top 5 Products Showcase</h1>
            <p class="lead">Discover the best products across all our partner companies</p>
            
            <!-- Quick navigation -->
            <div class="nav-category">
                <h5 class="mb-3">Jump to Category:</h5>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#most-visited" class="btn btn-outline-primary btn-sm"><i class="fas fa-eye"></i> Most Visited</a>
                    <a href="#top-rated" class="btn btn-outline-primary btn-sm"><i class="fas fa-star"></i> Top Rated</a>
                    <a href="#newest" class="btn btn-outline-primary btn-sm"><i class="fas fa-bolt"></i> Newest Products</a>
                    <a href="#trending" class="btn btn-outline-primary btn-sm"><i class="fas fa-chart-line"></i> Trending Products</a>
                    <a href="#recommended" class="btn btn-outline-primary btn-sm"><i class="fas fa-thumbs-up"></i> Most Recommended</a>
                </div>
            </div>
            
            <!-- Most Visited Products -->
            <section id="most-visited" class="product-section">
                <h2 class="section-header">Most Visited Products</h2>
                <p>These products have received the most visits from our customers, showcasing their popularity across all partner companies.</p>
                
                <?php if (empty($mostVisited)): ?>
                    <div class="alert alert-info">No product visit data available yet.</div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($mostVisited as $index => $product): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card product-card position-relative">
                                <div class="badge-rank"><?php echo $index + 1; ?></div>
                                <?php if ($index < 3): ?>
                                <div class="badge-category">
                                    <i class="fas fa-trophy"></i> 
                                    <?php echo ($index === 0) ? 'Most' : (($index === 1) ? 'Very' : 'Popular'); ?>
                                </div>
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
                                    <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="company-badge"><?php echo htmlspecialchars($product['company_name']); ?></span>
                                        <a href="product_details.php?company_id=<?php echo $product['company_id']; ?>&product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-center mt-3">
                        <a href="top_products.php" class="btn btn-outline-primary">View All Most Visited Products</a>
                    </div>
                <?php endif; ?>
            </section>
            
            <div class="section-divider"></div>
            
            <!-- Top Rated Products -->
            <section id="top-rated" class="product-section">
                <h2 class="section-header">Top Rated Products</h2>
                <p>Our customers love these products! Check out our highest-rated solutions based on customer reviews.</p>
                
                <?php if (empty($topRated)): ?>
                    <div class="alert alert-info">No product rating data available yet.</div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($topRated as $index => $product): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card product-card position-relative">
                                <div class="badge-rank"><?php echo $index + 1; ?></div>
                                <?php if ($index < 3): ?>
                                <div class="badge-category" style="background-color: #ffaa00;">
                                    <i class="fas fa-star"></i> 
                                    <?php echo ($index === 0) ? 'Top' : (($index === 1) ? '2nd Best' : '3rd Best'); ?>
                                </div>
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
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="company-badge"><?php echo htmlspecialchars($product['company_name']); ?></span>
                                        <a href="product_details.php?company_id=<?php echo $product['company_id']; ?>&product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-center mt-3">
                        <a href="top_products.php#top-rated" class="btn btn-outline-primary">View All Top Rated Products</a>
                    </div>
                <?php endif; ?>
            </section>
            
            <div class="section-divider"></div>
            
            <!-- Newest Products -->
            <section id="newest" class="product-section">
                <h2 class="section-header">Newest Products</h2>
                <p>Stay ahead of the curve with our latest product offerings. These recently added solutions showcase our partners' commitment to innovation.</p>
                
                <?php if (empty($newestProducts)): ?>
                    <div class="alert alert-info">No product data available yet.</div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($newestProducts as $index => $product): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card product-card position-relative">
                                <div class="badge-rank"><?php echo $index + 1; ?></div>
                                <?php if ($index < 3): ?>
                                <div class="badge-category" style="background-color: #28a745;">
                                    <i class="fas fa-bolt"></i> New
                                </div>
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
                                    <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="company-badge"><?php echo htmlspecialchars($product['company_name']); ?></span>
                                        <a href="product_details.php?company_id=<?php echo $product['company_id']; ?>&product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-center mt-3">
                        <a href="top_products.php#newest" class="btn btn-outline-primary">View All Newest Products</a>
                    </div>
                <?php endif; ?>
            </section>
            
            <div class="section-divider"></div>
            
            <!-- Trending Products -->
            <section id="trending" class="product-section">
                <h2 class="section-header">Trending Products</h2>
                <p>These products have shown significant growth in popularity over the last 30 days. Don't miss out on these trending solutions!</p>
                
                <?php if (empty($trendingProducts)): ?>
                    <div class="alert alert-info">No trending products data available yet.</div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($trendingProducts as $index => $product): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card product-card position-relative">
                                <div class="badge-rank"><?php echo $index + 1; ?></div>
                                <?php if ($index < 3): ?>
                                <div class="badge-category" style="background-color: #6f42c1;">
                                    <i class="fas fa-chart-line"></i> 
                                    <?php echo ($index === 0) ? 'Top' : (($index === 1) ? '2nd' : '3rd'); ?> Trending
                                </div>
                                <?php endif; ?>
                                <?php if (!empty($product['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php endif; ?>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span><i class="fas fa-chart-line"></i> <?php echo $product['recent_visits']; ?> visits in 30 days</span>
                                        <?php if (isset($product['growth_percentage'])): ?>
                                        <span><i class="fas fa-percentage"></i> <?php echo round($product['growth_percentage']); ?>% growth</span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="company-badge"><?php echo htmlspecialchars($product['company_name']); ?></span>
                                        <a href="product_details.php?company_id=<?php echo $product['company_id']; ?>&product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-center mt-3">
                        <a href="top_products.php#trending" class="btn btn-outline-primary">View All Trending Products</a>
                    </div>
                <?php endif; ?>
            </section>
            
            <div class="section-divider"></div>
            
            <!-- Most Recommended Products -->
            <section id="recommended" class="product-section">
                <h2 class="section-header">Most Recommended Products</h2>
                <p>These products have received exceptional reviews and frequent visits from our customers, making them our most highly recommended solutions.</p>
                
                <?php if (empty($mostRecommendedProducts)): ?>
                    <div class="alert alert-info">No recommended products data available yet.</div>
                <?php else: ?>
                    <div class="row">
                        <?php foreach ($mostRecommendedProducts as $index => $product): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card product-card position-relative">
                                <div class="badge-rank"><?php echo $index + 1; ?></div>
                                <?php if ($index < 3): ?>
                                <div class="badge-category" style="background-color: #4B9CD3;">
                                    <i class="fas fa-thumbs-up"></i> 
                                    <?php echo ($index === 0) ? 'Most' : (($index === 1) ? 'Highly' : 'Recommended'); ?>
                                </div>
                                <?php endif; ?>
                                <?php if (!empty($product['image_url'])): ?>
                                <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                                <?php endif; ?>
                                <div class="card-body">
                                    <h5 class="card-title"><?php echo htmlspecialchars($product['name']); ?></h5>
                                    <p class="card-text"><?php echo htmlspecialchars(substr($product['description'], 0, 100)) . '...'; ?></p>
                                    <div class="rating mb-1">
                                        <?php
                                        $rating = round($product['average_rating']);
                                        for ($i = 1; $i <= 5; $i++) {
                                            echo ($i <= $rating) ? '★' : '☆';
                                        }
                                        ?>
                                        <span class="rating-count">(<?php echo $product['review_count']; ?> reviews)</span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span><i class="fas fa-eye"></i> <?php echo $product['total_visits']; ?> visits</span>
                                        <?php if (isset($product['recommendation_score'])): ?>
                                        <span title="Our recommendation score is based on ratings and popularity"><i class="fas fa-award"></i> Score: <?php echo round($product['recommendation_score']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <p class="product-price">$<?php echo number_format($product['price'], 2); ?></p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="company-badge"><?php echo htmlspecialchars($product['company_name']); ?></span>
                                        <a href="product_details.php?company_id=<?php echo $product['company_id']; ?>&product_id=<?php echo $product['product_id']; ?>" class="btn btn-primary btn-sm">View Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="text-center mt-3">
                        <a href="top_products.php#recommended" class="btn btn-outline-primary">View All Recommended Products</a>
                    </div>
                <?php endif; ?>
            </section>
            
            <div class="text-center mt-4">
                <a href="products.php" class="btn btn-primary">Browse All Products</a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Smooth scrolling for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
            });
        });
    </script>
</body>
</html> 