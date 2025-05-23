<?php
// Start the session
session_start();

// Include database configuration
require_once 'config/db_config.php';

// Include common functions
require_once 'includes/functions.php';

// Get search query
$query = isset($_GET['query']) ? trim($_GET['query']) : '';

// Initialize variables
$products = [];
$hasResults = false;

// Perform search if query is provided
if (!empty($query)) {
    $products = searchProducts($query);
    $hasResults = !empty($products);
}

// Function to highlight search terms in text
function highlightSearchTerms($text, $searchQuery) {
    if (empty($searchQuery)) return $text;
    
    $searchTerms = explode(' ', $searchQuery);
    
    foreach ($searchTerms as $term) {
        if (strlen($term) >= 3) { // Only highlight terms with 3 or more characters
            $text = preg_replace('/(' . preg_quote($term, '/') . ')/i', '<span class="search-highlight">$1</span>', $text);
        }
    }
    
    return $text;
}

// Page title
$pageTitle = "Search Results - Enterprise Marketplace";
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
            <h1>Search Results</h1>
            
            <!-- Search Form -->
            <div class="row mb-4">
                <div class="col-md-8">
                    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="GET" class="d-flex">
                        <input type="text" name="query" class="form-control form-control-lg me-2" value="<?php echo htmlspecialchars($query); ?>" placeholder="Search for products...">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </form>
                </div>
            </div>
            
            <?php if (empty($query)): ?>
                <div class="alert alert-info">Please enter a search term to find products.</div>
            <?php elseif (!$hasResults): ?>
                <div class="alert alert-warning">No products found matching '<?php echo htmlspecialchars($query); ?>'.</div>
            <?php else: ?>
                <p>Found <?php echo count($products); ?> products matching '<?php echo htmlspecialchars($query); ?>'</p>
                
                <div class="row product-grid">
                    <?php foreach ($products as $product): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <?php if (!empty($product['image_url'])): ?>
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                            <?php endif; ?>
                            <div class="card-body">
                                <h5 class="card-title"><?php echo highlightSearchTerms(htmlspecialchars($product['name']), $query); ?></h5>
                                <p class="card-text"><?php echo highlightSearchTerms(htmlspecialchars(substr($product['description'], 0, 150) . '...'), $query); ?></p>
                                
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

    <!-- Footer -->
    <?php include 'includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 