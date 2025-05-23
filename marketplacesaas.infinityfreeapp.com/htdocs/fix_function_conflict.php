<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>Fix Function Conflict</h1>";

$functionsFile = __DIR__ . '/includes/functions.php';

// Check if the file exists
if (!file_exists($functionsFile)) {
    die("Error: functions.php file not found at " . $functionsFile);
}

// Read the file content
$content = file_get_contents($functionsFile);

// Check if the content was read successfully
if ($content === false) {
    die("Error: Unable to read the functions.php file.");
}

// Find the position of the duplicate function
$functionPos = strpos($content, "// Function to get all companies");

if ($functionPos === false) {
    echo "<p>No duplicate function was found in the file.</p>";
} else {
    // Find the end of the file
    $phpEndPos = strrpos($content, "?>");
    
    // Create the new content without the duplicate function
    $newContent = substr($content, 0, $functionPos) . "?>";
    
    // Write the fixed content back to the file
    if (file_put_contents($functionsFile, $newContent)) {
        echo "<p style='color: green;'>Successfully removed the duplicate function from functions.php</p>";
    } else {
        echo "<p style='color: red;'>Failed to update functions.php</p>";
    }
}

echo "<p><a href='facebook_products.php'>Go to Facebook Products Page</a></p>";
?> 