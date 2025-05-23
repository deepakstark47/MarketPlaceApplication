<?php
// Start the session for tracking purposes
session_start();

// Include configuration and functions
require_once 'config/site_config.php';
require_once 'config/db_config.php';
require_once 'includes/helpers.php';

// Current file and directory
$currentFile = __FILE__;
$currentDir = dirname(__FILE__);

// Page title
$pageTitle = "URL Debug - " . $config['site_title'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        pre {
            background: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
            margin-bottom: 20px;
            overflow-x: auto;
        }
        .card {
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container mt-5">
        <h1>URL Debug Information</h1>
        
        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Server Configuration</h4>
            </div>
            <div class="card-body">
                <pre><?php
                echo "SERVER REQUEST_URI: " . $_SERVER['REQUEST_URI'] . "\n";
                echo "SERVER PHP_SELF: " . $_SERVER['PHP_SELF'] . "\n";
                echo "SERVER SCRIPT_NAME: " . $_SERVER['SCRIPT_NAME'] . "\n";
                echo "SERVER DOCUMENT_ROOT: " . $_SERVER['DOCUMENT_ROOT'] . "\n";
                echo "SERVER HTTP_HOST: " . $_SERVER['HTTP_HOST'] . "\n";
                echo "CURRENT SCRIPT: " . __FILE__ . "\n";
                ?></pre>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Site Configuration</h4>
            </div>
            <div class="card-body">
                <pre><?php
                echo "config['base_url']: " . $config['base_url'] . "\n";
                echo "config['site_path']: " . $config['site_path'] . "\n";
                echo "config['site_title']: " . $config['site_title'] . "\n";
                ?></pre>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Test URLs with getSiteUrl() Function</h4>
            </div>
            <div class="card-body">
                <pre><?php
                echo "getSiteUrl(): " . getSiteUrl() . "\n";
                echo "getSiteUrl('index.php'): " . getSiteUrl('index.php') . "\n";
                echo "getSiteUrl('auth/login.php'): " . getSiteUrl('auth/login.php') . "\n";
                echo "getSiteUrl('/auth/login.php'): " . getSiteUrl('/auth/login.php') . "\n";
                ?></pre>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h4 class="mb-0">Test URLs</h4>
            </div>
            <div class="card-body">
                <ul class="list-group">
                    <li class="list-group-item">
                        <a href="<?php echo getSiteUrl('index.php'); ?>" target="_blank">Home Page</a>
                    </li>
                    <li class="list-group-item">
                        <a href="<?php echo getSiteUrl('auth/login.php'); ?>" target="_blank">Login Page</a>
                    </li>
                    <li class="list-group-item">
                        <a href="<?php echo getSiteUrl('auth/register.php'); ?>" target="_blank">Register Page</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html> 