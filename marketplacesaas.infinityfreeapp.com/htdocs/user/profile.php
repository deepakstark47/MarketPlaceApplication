<?php
/**
 * User Profile Page
 * 
 * Displays and allows editing of the user's profile information
 */

// Include necessary files
require_once '../config/site_config.php';
require_once '../config/db_config.php';
require_once '../includes/functions.php';
require_once '../includes/tracking_helper.php';

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login page
    header('Location: ' . getSiteUrl('auth/login.php?redirect=' . urlencode($_SERVER['REQUEST_URI'])));
    exit;
}

// Get user info
$user_id = $_SESSION['user_id'];
$user = getUserById($user_id);

// Get user activity stats
$db = getDBConnection();

// Count total page visits
$stmt = $db->prepare("
    SELECT COUNT(*) as total_visits,
           COUNT(DISTINCT CASE WHEN company_id IS NOT NULL THEN company_id END) as companies_visited,
           COUNT(DISTINCT CASE WHEN product_id IS NOT NULL THEN product_id END) as products_viewed
    FROM user_page_visits
    WHERE user_id = ?
");
$stmt->execute([$user_id]);
$activity_stats = $stmt->fetch();

// Count reviews
$stmt = $db->prepare("SELECT COUNT(*) as review_count FROM reviews WHERE user_id = ?");
$stmt->execute([$user_id]);
$review_count = $stmt->fetchColumn();

// Profile update message
$update_message = '';
$update_error = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    
    // Validate inputs
    if (empty($first_name) || empty($last_name) || empty($email)) {
        $update_error = 'First name, last name, and email are required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $update_error = 'Please enter a valid email address.';
    } else {
        try {
            // Start transaction
            $db->beginTransaction();
            
            // Update profile information
            $stmt = $db->prepare("
                UPDATE users 
                SET first_name = ?, last_name = ?, email = ?
                WHERE user_id = ?
            ");
            $stmt->execute([$first_name, $last_name, $email, $user_id]);
            
            // Handle password change if requested
            if (!empty($current_password) && !empty($new_password)) {
                if ($new_password !== $confirm_password) {
                    $update_error = 'New password and confirmation do not match.';
                } else {
                    // Verify current password
                    $stmt = $db->prepare("SELECT password_hash FROM users WHERE user_id = ?");
                    $stmt->execute([$user_id]);
                    $current_hash = $stmt->fetchColumn();
                    
                    if (password_verify($current_password, $current_hash)) {
                        // Update password
                        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                        $stmt = $db->prepare("UPDATE users SET password_hash = ? WHERE user_id = ?");
                        $stmt->execute([$new_hash, $user_id]);
                        
                        $update_message = 'Your profile and password have been updated successfully.';
                    } else {
                        $update_error = 'Current password is incorrect.';
                    }
                }
            } else {
                $update_message = 'Your profile has been updated successfully.';
            }
            
            // Commit transaction if no errors
            if (empty($update_error)) {
                $db->commit();
                
                // Refresh user data
                $user = getUserById($user_id);
            } else {
                $db->rollBack();
            }
        } catch (PDOException $e) {
            $db->rollBack();
            $update_error = 'Database error: ' . $e->getMessage();
        }
    }
}

/**
 * Check if user is logged in
 *
 * @return bool True if user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Get URL with proper site path
 *
 * @param string $path Path to append to URL
 * @return string Full URL
 */
function getUrl($path = '') {
    return getSiteUrl($path);
}

// Page title
$page_title = "My Profile";

// Include header
include_once '../includes/header.php';
?>

<div class="container py-4">
    <div class="row">
        <div class="col-md-3">
            <!-- User sidebar -->
            <?php include_once 'user_sidebar.php'; ?>
        </div>
        <div class="col-md-9">
            <!-- Profile Card -->
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">My Profile Information</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($update_message)): ?>
                        <div class="alert alert-success"><?php echo $update_message; ?></div>
                    <?php endif; ?>
                    
                    <?php if (!empty($update_error)): ?>
                        <div class="alert alert-danger"><?php echo $update_error; ?></div>
                    <?php endif; ?>
                    
                    <form method="post" action="">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="first_name" class="form-label">First Name</label>
                                <input type="text" class="form-control" id="first_name" name="first_name" value="<?php echo htmlspecialchars($user['first_name'] ?? ''); ?>" required>
                            </div>
                            <div class="col-md-6">
                                <label for="last_name" class="form-label">Last Name</label>
                                <input type="text" class="form-control" id="last_name" name="last_name" value="<?php echo htmlspecialchars($user['last_name'] ?? ''); ?>" required>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" value="<?php echo htmlspecialchars($user['username']); ?>" readonly>
                            <div class="form-text">Username cannot be changed</div>
                        </div>
                        
                        <h5 class="mt-4 mb-3">Change Password</h5>
                        <div class="mb-3">
                            <label for="current_password" class="form-label">Current Password</label>
                            <input type="password" class="form-control" id="current_password" name="current_password">
                        </div>
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="new_password" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="new_password" name="new_password">
                            </div>
                            <div class="col-md-6">
                                <label for="confirm_password" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password">
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Activity Stats Card -->
            <div class="card shadow-sm">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0">My Activity Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-3">
                            <div class="display-4"><?php echo number_format($activity_stats['total_visits'] ?? 0); ?></div>
                            <p class="text-muted">Total Page Visits</p>
                        </div>
                        <div class="col-md-4 text-center mb-3">
                            <div class="display-4"><?php echo number_format($activity_stats['products_viewed'] ?? 0); ?></div>
                            <p class="text-muted">Products Viewed</p>
                        </div>
                        <div class="col-md-4 text-center mb-3">
                            <div class="display-4"><?php echo number_format($review_count ?? 0); ?></div>
                            <p class="text-muted">Reviews Posted</p>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="activity.php" class="btn btn-outline-primary">View Detailed Activity</a>
                        <a href="my_reviews.php" class="btn btn-outline-secondary ms-2">View My Reviews</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
// Include footer
include_once '../includes/footer.php';
?> 