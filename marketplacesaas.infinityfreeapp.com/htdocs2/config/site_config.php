<?php
/**
 * Site Configuration
 * 
 * This file contains centralized configuration settings for the marketplace
 * Settings are loaded from environment variables with fallback to default values
 * For local development, you can set these variables in a .env file
 */

// Load environment variables from .env file if it exists and the function exists
if (function_exists('getenv') && file_exists(__DIR__ . '/../.env')) {
    // If you're using a .env file parser like phpdotenv, you would load it here
    // For example: $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../');
    // $dotenv->load();
}

// Environment (development, staging, production)
$config['environment'] = getenv('APP_ENV') ?: 'development';

// Base URL for marketplace (no trailing slash)
$config['base_url'] = getenv('APP_URL') ?: 'https://marketplacesaas.infinityfreeapp.com';

// Auth Service URL for SSO
$config['auth_service_url'] = getenv('AUTH_SERVICE_URL') ?: 'https://authservice.infinityfreeapp.com';

// Website folder path (used for file includes, empty if site is in root)
$config['site_path'] = getenv('APP_PATH') ?: '';

// Website title
$config['site_title'] = getenv('APP_TITLE') ?: 'Enterprise Marketplace';

// Database configuration for cloud deployment
$config['database'] = [
    'host' => getenv('DB_HOST') ?: 'sql201.infinityfree.com',
    'name' => getenv('DB_NAME') ?: 'if0_39029951_marketplace',
    'user' => getenv('DB_USER') ?: 'if0_39029951',
    'pass' => getenv('DB_PASS') ?: 'Gamers7079059s',
    'port' => getenv('DB_PORT') ?: 3306
];

// Development mode
$config['dev_mode'] = getenv('DEV_MODE') ? true : ($config['environment'] === 'development');

// Company information with environment-specific URLs
$config['companies'] = [
    1 => [
        'name' => 'TechTrend Innovations',
        'url' => getenv('COMPANY_1_URL') ?: 'https://techtrendv2saas.infinityfreeapp.com',
        'description' => 'Leading software development company',
        'logo' => 'images/companies/techtrend_logo.png'
    ],
    2 => [
        'name' => 'DataSphere Solutions',
        'url' => getenv('COMPANY_2_URL') ?: 'https://dataspherev2.infinityfreeapp.com',
        'description' => 'Premier data analytics and solutions provider',
        'logo' => 'images/companies/datasphere_logo.png'
    ],
    3 => [
        'name' => 'CloudPeak Systems',
        'url' => getenv('COMPANY_3_URL') ?: 'https://edgeheathsaas.infinityfreeapp.com',
        'description' => 'Innovative cloud infrastructure and services',
        'logo' => 'images/companies/cloudpeak_logo.png'
    ]
];

// Function to get company info from config
function getCompanyFromConfig($companyId) {
    global $config;
    
    if (isset($config['companies'][$companyId])) {
        return $config['companies'][$companyId];
    }
    
    return null;
}

// Function to get base URL with optional path
function getBaseUrl($path = '') {
    global $config;
    
    $url = $config['base_url'];
    if (!empty($path)) {
        $url .= '/' . ltrim($path, '/');
    }
    
    return $url;
}

// Site-wide settings
$config['settings'] = [
    'products_per_page' => getenv('PRODUCTS_PER_PAGE') ?: 9,
    'top_products_limit' => getenv('TOP_PRODUCTS_LIMIT') ?: 5,
    'enable_reviews' => getenv('ENABLE_REVIEWS') !== false ? true : (bool)getenv('ENABLE_REVIEWS'),
    'enable_tracking' => getenv('ENABLE_TRACKING') !== false ? true : (bool)getenv('ENABLE_TRACKING'),
    'admin_email' => getenv('ADMIN_EMAIL') ?: 'admin@marketplace.com'
];

// Function to get a setting
function getSetting($key, $default = null) {
    global $config;
    
    if (isset($config['settings'][$key])) {
        return $config['settings'][$key];
    }
    
    return $default;
}

// Helper function to get URL with site path
function getSiteUrl($path = '') {
    global $config;
    
    $url = $config['base_url'] . $config['site_path'];
    if (!empty($path)) {
        $url .= '/' . ltrim($path, '/');
    }
    
    return $url;
}
?> 