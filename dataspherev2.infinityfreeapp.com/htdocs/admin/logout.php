<?php
session_start();

// Include configuration
require_once '../config/site_config.php';

// Unset admin session
$_SESSION['admin'] = false;
session_destroy();

// Redirect to login page
header("Location: login.php");
exit;
?> 