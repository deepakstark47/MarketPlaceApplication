<?php
/**
 * Site Configuration for Auth Service
 * 
 * Centralized configuration for the SSO Auth Service
 */

// Load environment variables from .env file if it exists and the function exists
if (function_exists('getenv') && file_exists(__DIR__ . '/../.env')) {
    // If you're using a .env file parser like phpdotenv, you would load it here
}

// Determine environment
$env = getenv('APP_ENV') ?: 'development';

// Auth Service configuration
$config = [
    // Environment (development, staging, production)
    'environment' => $env,
    
    // Base URL for the auth service (no trailing slash)
    'base_url' => getenv('BASE_URL') ?: 'https://authservice.infinityfreeapp.com',
    
    // Token settings
    'token' => [
        'expiration' => getenv('TOKEN_EXPIRATION') ?: 120, // 2 minutes in seconds
        'secret' => getenv('TOKEN_SECRET') ?: 'f9a4b3c2d1e0a8b7c6d5e4f3a2b1c0d9e8f7a6b5c4d3e2f1a0b9c8d7e6f5a4'
    ],
    
    // Database configuration
    'database' => [
        'host' => getenv('DB_HOST') ?: 'sql201.infinityfree.com',
        'name' => getenv('DB_NAME') ?: 'if0_39029951_marketplace',
        'user' => getenv('DB_USER') ?: 'if0_39029951',
        'pass' => getenv('DB_PASS') ?: 'Gamers7079059s',
        'port' => getenv('DB_PORT') ?: 3306
    ],
    
    // Connected applications
    'applications' => [
        'marketplace' => [
            'name' => 'Enterprise Marketplace',
            'url' => getenv('MARKETPLACE_URL') ?: 'https://marketplacesaas.infinityfreeapp.com',
            'redirect_uri' => '/auth/callback.php'
        ],
        'company_a' => [
            'name' => 'TechTrend Innovations',
            'url' => getenv('COMPANY_A_URL') ?: 'https://techtrendv2saas.infinityfreeapp.com',
            'redirect_uri' => '/auth/callback.php'
        ],
        'company_b' => [
            'name' => 'DataSphere Solutions',
            'url' => getenv('COMPANY_B_URL') ?: 'https://dataspherev2.infinityfreeapp.com',
            'redirect_uri' => '/auth/callback.php'
        ],
        'company_c' => [
            'name' => 'CloudPeak Systems',
            'url' => getenv('COMPANY_C_URL') ?: 'https://edgeheathsaas.infinityfreeapp.com',
            'redirect_uri' => '/auth/callback.php'
        ]
    ],
    
    // Development mode - automatically determined by environment
    'dev_mode' => $env === 'development'
];

// Helper functions

/**
 * Get a configuration value
 * 
 * @param string $key Dot notation key (e.g., 'token.expiration')
 * @param mixed $default Default value if key doesn't exist
 * @return mixed Configuration value or default
 */
function getConfig($key, $default = null) {
    global $config;
    
    $parts = explode('.', $key);
    $value = $config;
    
    foreach ($parts as $part) {
        if (!isset($value[$part])) {
            return $default;
        }
        $value = $value[$part];
    }
    
    return $value;
}

/**
 * Get base URL with optional path
 * 
 * @param string $path Optional path to append to base URL
 * @return string Full URL
 */
function getBaseUrl($path = '') {
    global $config;
    
    $url = $config['base_url'];
    if (!empty($path)) {
        $url .= '/' . ltrim($path, '/');
    }
    
    return $url;
}

/**
 * Get application info
 * 
 * @param string $appId Application ID (e.g., 'marketplace', 'company_a')
 * @return array|null Application information or null if not found
 */
function getApplicationInfo($appId) {
    global $config;
    
    if (isset($config['applications'][$appId])) {
        return $config['applications'][$appId];
    }
    
    return null;
} 