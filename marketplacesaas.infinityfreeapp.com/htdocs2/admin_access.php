<?php
/**
 * Admin Access Helper
 * 
 * This file provides a direct way to access the admin portal for testing purposes.
 * DO NOT USE IN PRODUCTION - this bypasses normal security measures.
 */

// Start session
session_start();

// Set admin session variables for testing
$_SESSION['admin_logged_in'] = true;
$_SESSION['admin_id'] = 1;
$_SESSION['admin_username'] = 'AdminUser';

// Redirect to admin dashboard
header('Location: adminportal/dashboard.php');
exit;
?> 