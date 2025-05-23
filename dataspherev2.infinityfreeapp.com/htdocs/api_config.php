<?php
/**
 * API Configuration
 * 
 * This file configures API endpoints for integration with other company sites.
 * Endpoints are determined based on environment.
 */

// Include site configuration if not already included
if (!function_exists('getConfig')) {
    require_once __DIR__ . '/config/site_config.php';
}

// Get API URLs from configuration
$companyAUrl = getConfig('company_urls.companyA');
$companyCUrl = getConfig('company_urls.companyC');
$marketplaceUrl = getConfig('marketplace.url');

// Use dev_mode from site_config.php
$dev_mode = getConfig('dev_mode');

// Sample API and production API endpoints
$companyASampleEndpoint = getenv('COMPANY_A_SAMPLE_ENDPOINT') ?: 'sample_api_data.php?company=a';
$companyCSampleEndpoint = getenv('COMPANY_C_SAMPLE_ENDPOINT') ?: 'sample_api_data.php?company=c';
$companyAProdEndpoint = getenv('COMPANY_A_PROD_ENDPOINT') ?: '/api/users.php?api=users';
$companyCProdEndpoint = getenv('COMPANY_C_PROD_ENDPOINT') ?: '/api/users.php?api=users';

if ($dev_mode) {
    // Development endpoints (uses local sample data)
    define('COMPANY_A_API_ENDPOINT', $companyASampleEndpoint);
    define('COMPANY_C_API_ENDPOINT', $companyCSampleEndpoint);
} else {
    // Production endpoints
    define('COMPANY_A_API_ENDPOINT', $companyAUrl . $companyAProdEndpoint);
    define('COMPANY_C_API_ENDPOINT', $companyCUrl . $companyCProdEndpoint);
}

// Define base API URL for this site
define('API_BASE_URL', getConfig('base_url') . '/api');

// API timeout and retry settings
define('API_TIMEOUT', getConfig('api.timeout', 30));
define('API_RETRIES', getConfig('api.retries', 3));
?> 