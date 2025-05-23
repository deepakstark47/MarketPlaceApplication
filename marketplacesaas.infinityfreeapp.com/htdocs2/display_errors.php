<?php
// Script to display PHP errors for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h1>PHP Error Settings</h1>";
echo "<p>Error display is now enabled.</p>";

echo "<h2>PHP Information</h2>";
echo "<pre>";
echo "PHP Version: " . phpversion() . "\n";
echo "display_errors = " . ini_get('display_errors') . "\n";
echo "error_reporting = " . ini_get('error_reporting') . "\n";
echo "error_log = " . ini_get('error_log') . "\n";
echo "</pre>";

echo "<h2>Testing Product Details Page</h2>";
echo "<p><a href='debug_product.php'>Run Debug Product Script</a></p>";
echo "<p><a href='product_details.php?company_id=1&product_id=1'>View Product (Company 1, ID 1)</a></p>";
echo "<p><a href='product_details.php?company_id=2&product_id=1'>View Product (Company 2, ID 1)</a></p>";
echo "<p><a href='product_details.php?company_id=3&product_id=1'>View Product (Company 3, ID 1)</a></p>";

echo "<p><a href='index.php'>Back to Home</a></p>";
?> 