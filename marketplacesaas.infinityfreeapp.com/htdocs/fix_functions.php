<?php
// This script will fix the duplicate getAllCompanies() function in functions.php

// Get the contents of the original file
$functionsContent = file_get_contents('includes/functions.php');

// Find and remove the duplicate getAllCompanies function
$pattern = '/\/\/ Function to get all companies\s*function getAllCompanies\(\)\s*\{[\s\S]*?\}\s*\?>/';
$modifiedContent = preg_replace($pattern, '?>', $functionsContent);

// Write the fixed content back to the file
if (file_put_contents('includes/functions.php', $modifiedContent)) {
    echo "<p style='color:green;'>Successfully fixed the duplicate function in functions.php</p>";
} else {
    echo "<p style='color:red;'>Failed to update functions.php</p>";
}

echo "<p><a href='facebook_products.php'>Go to Facebook Products Page</a></p>";
?> 