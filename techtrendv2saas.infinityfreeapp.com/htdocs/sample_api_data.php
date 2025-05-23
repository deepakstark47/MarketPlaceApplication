<?php
// Simple script to simulate the API responses from Company B and Company C
// This is for development and testing only

// Get the company parameter from the URL
$company = isset($_GET['company']) ? $_GET['company'] : '';

// Define sample data for each company
$companyBUsers = [
    [
        "id" => 1,
        "name" => "Robert Johnson",
        "email" => "robert.johnson@companyb.com",
        "position" => "CTO",
        "department" => "Executive"
    ],
    [
        "id" => 2,
        "name" => "Sarah Williams",
        "email" => "sarah.williams@companyb.com",
        "position" => "Lead Developer",
        "department" => "Engineering"
    ],
    [
        "id" => 3,
        "name" => "David Lee",
        "email" => "david.lee@companyb.com",
        "position" => "UI/UX Specialist",
        "department" => "Design"
    ]
];

$companyCUsers = [
    [
        "id" => 1,
        "name" => "Jennifer Adams",
        "email" => "jennifer.adams@companyc.com",
        "position" => "Product Manager",
        "department" => "Product"
    ],
    [
        "id" => 2,
        "name" => "Mark Davis",
        "email" => "mark.davis@companyc.com",
        "position" => "QA Engineer",
        "department" => "Quality Assurance"
    ],
    [
        "id" => 3,
        "name" => "Lisa Brown",
        "email" => "lisa.brown@companyc.com",
        "position" => "Marketing Specialist",
        "department" => "Marketing"
    ]
];

// Set the content type to JSON
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Allow cross-origin requests

// Return data based on company parameter
if ($company === 'b') {
    echo json_encode($companyBUsers);
} elseif ($company === 'c') {
    echo json_encode($companyCUsers);
} else {
    echo json_encode(["error" => "Invalid company specified"]);
}
?> 