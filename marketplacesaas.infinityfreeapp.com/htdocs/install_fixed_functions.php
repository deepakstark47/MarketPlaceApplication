<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>Install Fixed Functions File</h1>";

// Check if the fixed file exists
if (!file_exists('includes/fixed_functions.php')) {
    die("Error: Fixed functions file not found. Please make sure includes/fixed_functions.php exists.");
}

// Create a backup of the original file
$originalFile = 'includes/functions.php';
$backupFile = 'includes/functions.php.bak';

if (file_exists($originalFile)) {
    if (copy($originalFile, $backupFile)) {
        echo "<p>Created backup of original functions.php as functions.php.bak</p>";
    } else {
        echo "<p style='color: red;'>Warning: Failed to create backup file. Continuing anyway.</p>";
    }
    
    // Copy the fixed file over the original
    if (copy('includes/fixed_functions.php', $originalFile)) {
        echo "<p style='color: green;'>Successfully installed fixed functions.php!</p>";
    } else {
        echo "<p style='color: red;'>Failed to install fixed functions.php. Please check file permissions.</p>";
    }
} else {
    echo "<p style='color: red;'>Original functions.php not found. Cannot proceed with installation.</p>";
}

echo "<p><a href='facebook_products.php'>Go to Facebook Products Page</a></p>";
?> 