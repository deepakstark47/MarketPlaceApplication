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

/**
 * Get API endpoint for Company B
 * Selects between development and production endpoints based on environment
 * 
 * @return string The full API endpoint URL
 */
function getCompanyBApiEndpoint() {
    $companyBUrl = getConfig('urls.companyB');
    $dev_mode = getConfig('dev_mode');
    
    if ($dev_mode) {
        // Development endpoint (uses local sample data)
        return getConfig('api.endpoints.company_b_sample');
    } else {
        // Production endpoint (full URL)
        return $companyBUrl . getConfig('api.endpoints.company_b_prod');
    }
}

/**
 * Get API endpoint for Company C
 * Selects between development and production endpoints based on environment
 * 
 * @return string The full API endpoint URL
 */
function getCompanyCApiEndpoint() {
    $companyCUrl = getConfig('urls.companyC');
    $dev_mode = getConfig('dev_mode');
    
    if ($dev_mode) {
        // Development endpoint (uses local sample data)
        return getConfig('api.endpoints.company_c_sample');
    } else {
        // Production endpoint (full URL)
        return $companyCUrl . getConfig('api.endpoints.company_c_prod');
    }
}

/**
 * Get base API URL for this site
 * 
 * @return string The base API URL
 */
function getApiBaseUrl() {
    return getConfig('urls.api');
}

/**
 * Get API timeout setting
 * 
 * @return int Timeout in seconds
 */
function getApiTimeout() {
    return getConfig('api.timeout', 30);
}

/**
 * Get API retry count
 * 
 * @return int Number of retries
 */
function getApiRetries() {
    return getConfig('api.retries', 3);
}
?> 