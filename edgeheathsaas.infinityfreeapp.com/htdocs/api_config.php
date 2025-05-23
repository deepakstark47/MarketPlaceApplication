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
$companyBUrl = getConfig('company_urls.companyB');
$marketplaceUrl = getConfig('marketplace.url');

// Use dev_mode from site_config.php
$dev_mode = getConfig('dev_mode');

// Sample API and production API endpoints
$companyASampleEndpoint = getenv('COMPANY_A_SAMPLE_ENDPOINT') ?: 'sample_api_data.php?company=a';
$companyBSampleEndpoint = getenv('COMPANY_B_SAMPLE_ENDPOINT') ?: 'sample_api_data.php?company=b';
$companyAProdEndpoint = getenv('COMPANY_A_PROD_ENDPOINT') ?: '/api/users.php?api=users';
$companyBProdEndpoint = getenv('COMPANY_B_PROD_ENDPOINT') ?: '/api/users.php?api=users';

if ($dev_mode) {
    // Development endpoints (uses local sample data)
    define('COMPANY_A_API_ENDPOINT', $companyASampleEndpoint);
    define('COMPANY_B_API_ENDPOINT', $companyBSampleEndpoint);
} else {
    // Production endpoints
    define('COMPANY_A_API_ENDPOINT', $companyAUrl . $companyAProdEndpoint);
    define('COMPANY_B_API_ENDPOINT', $companyBUrl . $companyBProdEndpoint);
}

// Define base API URL for this site
define('API_BASE_URL', getConfig('base_url') . '/api');

// API timeout and retry settings
define('API_TIMEOUT', getConfig('api.timeout', 30));
define('API_RETRIES', getConfig('api.retries', 3));
?> 