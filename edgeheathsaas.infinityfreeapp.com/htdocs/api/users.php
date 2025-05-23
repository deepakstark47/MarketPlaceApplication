<?php
// Include the user service file
require_once '../user_service.php';

// Set the content type to JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Allow cross-origin requests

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