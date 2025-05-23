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

// Set the response header to JSON
header('Content-Type: application/json');

// Check if this is an AJAX request
if(!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to like products']);
    exit;
}

// Check if product ID is provided
if (!isset($_POST['fb_product_id']) || !is_numeric($_POST['fb_product_id'])) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit;
}

$fbProductId = (int)$_POST['fb_product_id'];
$userId = $_SESSION['user_id'];

// Toggle the thumbs up status
try {
    $conn = getDBConnection();
    
    // Check if user has already liked this product
    $checkStmt = $conn->prepare("
        SELECT thumb_id FROM facebook_product_thumbs
        WHERE fb_product_id = ? AND user_id = ?
    ");
    $checkStmt->execute([$fbProductId, $userId]);
    $existingThumb = $checkStmt->fetch();
    
    $status = '';
    
    if ($existingThumb) {
        // Remove thumb
        $stmt = $conn->prepare("
            DELETE FROM facebook_product_thumbs
            WHERE fb_product_id = ? AND user_id = ?
        ");
        $success = $stmt->execute([$fbProductId, $userId]);
        $status = 'unliked';
    } else {
        // Add thumb
        $stmt = $conn->prepare("
            INSERT INTO facebook_product_thumbs 
            (fb_product_id, user_id) 
            VALUES (?, ?)
        ");
        $success = $stmt->execute([$fbProductId, $userId]);
        $status = 'liked';
    }
    
    if ($success) {
        // Get updated count
        $countStmt = $conn->prepare("
            SELECT COUNT(*) AS count FROM facebook_product_thumbs
            WHERE fb_product_id = ?
        ");
        $countStmt->execute([$fbProductId]);
        $result = $countStmt->fetch();
        $newCount = $result['count'];
        
        // Update count in facebook_products table
        $updateStmt = $conn->prepare("
            UPDATE facebook_products
            SET thumbs_up_count = ?
            WHERE fb_product_id = ?
        ");
        $updateStmt->execute([$newCount, $fbProductId]);
        
        echo json_encode([
            'success' => true,
            'status' => $status,
            'new_count' => $newCount
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update like status']);
    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?> 