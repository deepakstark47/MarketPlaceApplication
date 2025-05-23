<?php
/**
 * SSO Debug Tool
 * This file helps diagnose SSO issues by showing configuration and session data
 */

// Include config
require_once 'config/site_config.php';

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Turn on all error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Headers to prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");
header("Expires: 0");
?>
<!DOCTYPE html>
<html>
<head>
    <title>SSO Debug - Company A</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        h1 { color: #333; }
        h2 { color: #666; margin-top: 30px; }
        pre { background: #f5f5f5; padding: 10px; border: 1px solid #ddd; overflow: auto; }
        .success { color: green; }
        .error { color: red; }
        .highlight { background-color: #ffffcc; }
    </style>
</head>
<body>
    <h1>SSO Debug Information - Company A</h1>
    
    <h2>SSO Configuration</h2>
    <pre>
Auth Service URL: <?php echo getConfig('urls.auth_service'); ?>

Auto SSO Enabled: <?php echo getConfig('features.enable_auto_sso') ? 'Yes' : 'No'; ?>
Company ID: <?php echo $appId = 'company_a'; ?>
    </pre>
    
    <h2>Session Information</h2>
    <pre>
Session Status: <?php echo session_status() == PHP_SESSION_ACTIVE ? 'Active' : 'Not Active'; ?>

Session Data:
<?php 
    if (!empty($_SESSION)) {
        foreach ($_SESSION as $key => $value) {
            echo htmlspecialchars($key) . ': ' . htmlspecialchars(is_array($value) ? json_encode($value) : $value) . "\n";
        }
    } else {
        echo "No session data found";
    }
?>
    </pre>
    
    <h2>SSO Functions Test</h2>
    <?php
    // Test auth service URL
    $authService = getConfig('urls.auth_service');
    $testUrl = $authService . '/check_session.php?app=' . urlencode($appId);
    
    $checkResult = false;
    $responseCode = 0;
    $errorMessage = '';
    
    try {
        // Create a stream context with timeout
        $context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 5,
                'ignore_errors' => true
            ],
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false
            ]
        ]);
        
        // Make a test request to check_session.php
        $response = @file_get_contents($testUrl, false, $context);
        
        // Get HTTP response code
        if (isset($http_response_header)) {
            foreach ($http_response_header as $header) {
                if (preg_match('/^HTTP\/\d\.\d\s+(\d+)/', $header, $matches)) {
                    $responseCode = intval($matches[1]);
                    break;
                }
            }
        }
        
        $checkResult = ($response !== false);
    } catch (Exception $e) {
        $errorMessage = $e->getMessage();
        $checkResult = false;
    }
    ?>
    
    <pre class="<?php echo $checkResult ? 'success' : 'error'; ?>">
Test URL: <?php echo htmlspecialchars($testUrl); ?>

Result: <?php echo $checkResult ? 'Success' : 'Failed'; ?>
Response Code: <?php echo $responseCode; ?>
<?php if (!empty($errorMessage)): ?>
Error: <?php echo htmlspecialchars($errorMessage); ?>
<?php endif; ?>
    </pre>
    
    <h2>Actions</h2>
    <p>
        <a href="<?php echo getBaseUrl(); ?>">Go to Home Page</a> | 
        <a href="<?php echo getBaseUrl('login.php'); ?>">Go to Login Page</a> | 
        <a href="<?php echo getBaseUrl('logout.php'); ?>">Logout</a>
    </p>
    
    <h2>Debug $_GET Parameters</h2>
    <pre>
<?php print_r($_GET); ?>
    </pre>
    
    <h2>Debug $_SERVER Information</h2>
    <pre>
SCRIPT_NAME: <?php echo $_SERVER['SCRIPT_NAME']; ?>
REQUEST_URI: <?php echo $_SERVER['REQUEST_URI']; ?>
HTTP_HOST: <?php echo $_SERVER['HTTP_HOST']; ?>
HTTPS: <?php echo isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'on' : 'off'; ?>
    </pre>
    
    <p><small>Generated at: <?php echo date('Y-m-d H:i:s'); ?></small></p>
</body>
</html> 