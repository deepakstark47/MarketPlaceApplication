<?php
/**
 * Helper Functions
 * Common utility functions used throughout the marketplace
 */

/**
 * Get the base URL for the marketplace
 * 
 * @param string $path Path to append to base URL
 * @return string Full URL
 */
function getUrl($path = '') {
    global $config;
    
    // Base URL without trailing slash
    $baseUrl = $config['base_url'];
    
    // Clean the path by removing leading/trailing slashes
    if (!empty($path)) {
        $path = trim($path, '/');
        return $baseUrl . '/' . $path;
    }
    
    return $baseUrl;
}

/**
 * Get the Auth Service URL
 * 
 * @param string $path Path to append to Auth Service URL
 * @return string Full Auth Service URL
 */
function getAuthServiceUrl($path = '') {
    global $config;
    
    // Auth Service URL without trailing slash
    $baseUrl = $config['auth_service_url'];
    
    // Clean the path by removing leading/trailing slashes
    if (!empty($path)) {
        $path = trim($path, '/');
        return $baseUrl . '/' . $path;
    }
    
    return $baseUrl;
}

/**
 * Generate relative path for includes
 * 
 * @param int $levels Number of directory levels to go up
 * @return string Path prefix for includes
 */
function getRelativePath($levels = 1) {
    $path = '';
    for ($i = 0; $i < $levels; $i++) {
        $path .= '../';
    }
    return $path;
}

/**
 * Debug function to display information about the current request
 * 
 * @param bool $die Whether to stop execution after displaying debug info
 */
function debugRequest($die = false) {
    echo "<pre style='background:#f5f5f5;padding:10px;border:1px solid #ddd;'>";
    echo "<strong>SERVER REQUEST_URI:</strong> " . $_SERVER['REQUEST_URI'] . "\n";
    echo "<strong>SERVER PHP_SELF:</strong> " . $_SERVER['PHP_SELF'] . "\n";
    echo "<strong>SERVER SCRIPT_NAME:</strong> " . $_SERVER['SCRIPT_NAME'] . "\n";
    echo "<strong>SERVER DOCUMENT_ROOT:</strong> " . $_SERVER['DOCUMENT_ROOT'] . "\n";
    echo "<strong>CURRENT FILE:</strong> " . __FILE__ . "\n";
    echo "</pre>";
    
    if ($die) {
        die();
    }
}

/**
 * Create debug log entry
 * 
 * @param string $message Message to log
 * @param string $type Log type (info, error, warning)
 */
function logDebug($message, $type = 'info') {
    error_log("[MarketPlace-$type] " . $message);
}
?> 