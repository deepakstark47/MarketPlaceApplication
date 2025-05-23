<?php
// Include required configuration files
require_once '../config/site_config.php';
require_once '../api_config.php';
require_once '../user_service.php';

// Set the content type to JSON
header('Content-Type: application/json');

// Get the allowed origins from config or use default '*'
$allowed_origin = getSetting('api_allowed_origin', '*');
header('Access-Control-Allow-Origin: ' . $allowed_origin);

// Check if this is an API request
if (isset($_GET['api']) && $_GET['api'] == 'users') {
    // Return the Company A users
    echo json_encode(getCompanyAUsers());
} else {
    // Return an error if the API parameter is not set
    echo json_encode(["error" => "Invalid API request"]);
}
exit;
?> 