<?php
/**
 * User Reviews Page for CompanyA
 * 
 * Shows all reviews submitted by the user specifically for CompanyA products
 */

// Include necessary files
require_once '../db_config.php';
require_once '../product_service.php';
require_once '../user_service.php';
require_once '../tracking_helper.php';

// Include configuration if not already included
if (!function_exists('getConfig')) {
    require_once '../config/site_config.php';
}

// Get user service instance
$userService = new UserService();

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure user is logged in
if (!$userService->isLoggedIn()) {
    // Redirect to login page
    header('Location: ../login.php?redirect=' . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

// Get user info
$currentUser = $userService->getCurrentUser();
$user_id = $currentUser['user_id'];

// Get company ID and product table from configuration
$company_id = getCompanyId();
$products_table = getConfig('database.products_table', 'company_a_products');
$company_name = getConfig('site.title');

// Function to get user reviews for this specific company
function getUserCompanyReviews($user_id, $company_id, $products_table) {
    try {
        $db = getDBConnection();
        
        // Query to get reviews from this company only
        $stmt = $db->prepare("
            SELECT r.*, 
                   (SELECT name FROM $products_table WHERE product_id = r.product_id) AS product_name,
                   CONCAT('/products/product.php?id=', r.product_id) AS product_url
            FROM reviews r
            WHERE r.user_id = ? AND r.company_id = ?
            ORDER BY r.created_at DESC
        ");
        
        $stmt->execute([$user_id, $company_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        error_log("Error retrieving user reviews: " . $e->getMessage());
        return [];
    }
}

// Get all user reviews for this company
$reviews = getUserCompanyReviews($user_id, $company_id, $products_table);

// Page title
$page_title = "My Reviews";

// Include header
include_once '../navbar.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - <?php echo htmlspecialchars($company_name); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/styles.css">
    <link rel="stylesheet" href="../css/user_pages.css">
</head>
<body>

<div class="container py-4">
    <div class="row">
        <div class="col-md-3">
            <!-- User sidebar -->
            <?php include_once 'user_sidebar.php'; ?>
        </div>
        <div class="col-md-9">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">My Product Reviews for <?php echo htmlspecialchars($company_name); ?></h5>
                </div>
                <div class="card-body">
                    <?php if (empty($reviews)): ?>
                        <div class="alert alert-info">
                            You haven't reviewed any <?php echo htmlspecialchars($company_name); ?> products yet. Visit our product pages to leave reviews!
                        </div>
                    <?php else: ?>
                        <div class="row row-cols-1 row-cols-md-2 g-4">
                            <?php foreach ($reviews as $review): ?>
                                <div class="col">
                                    <div class="card h-100">
                                        <div class="card-header">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <h6 class="mb-0"><?php echo htmlspecialchars($review['product_name']); ?></h6>
                                                <div class="text-warning">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <?php if ($i <= $review['rating']): ?>
                                                            <i class="fas fa-star"></i>
                                                        <?php else: ?>
                                                            <i class="far fa-star"></i>
                                                        <?php endif; ?>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                            <small class="text-muted">
                                                <?php echo date('M d, Y', strtotime($review['created_at'])); ?>
                                            </small>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-text"><?php echo nl2br(htmlspecialchars($review['review_text'])); ?></p>
                                        </div>
                                        <div class="card-footer bg-transparent border-top-0">
                                            <a href="<?php echo htmlspecialchars($review['product_url']); ?>" class="btn btn-sm btn-outline-primary">
                                                View Product
                                            </a>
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
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php include_once '../footer.php'; ?> 