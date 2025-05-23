# Configuration System for TechTrend Innovations (CompanyA)

This configuration system centralizes all application settings, making it easier to deploy the application across different environments.

## Files

- `site_config.php` - Core configuration file with all application settings
- Database configuration is automatically loaded from site_config.php via db_config.php

## How to Use

### Accessing Configuration Values

Use the `getConfig()` helper function with dot notation to access any configuration value:

```php
// Get a configuration value with a default fallback
$siteTitle = getConfig('site.title', 'TechTrend Innovations');
$maxProducts = getConfig('pagination.products_per_page', 6);

// URL handling with built-in helpers
$baseUrl = getBaseUrl();
$pageUrl = getBaseUrl('products.php');
$marketplaceUrl = getMarketplaceUrl();
```

### URL Configuration

When deploying to different environments, update the URL settings in the `urls` section:

```php
'urls' => [
    'base' => 'http://production-server.com', // Base URL for this site
    'marketplace' => 'http://marketplace.company.com', // URL to the central marketplace
    'companyB' => 'http://company-b.com', // URL to Company B site
    'companyC' => 'http://company-c.com', // URL to Company C site
    'api' => 'http://api.company-a.com' // API base URL
]
```

### Database Configuration

Database settings are centralized in the `database` section. Update connection parameters as needed for different environments:

```php
'database' => [
    'host' => 'localhost', // Use your database host
    'name' => 'production_db',
    'user' => 'db_user',
    'pass' => 'secure_password',
    'port' => 3306
]
```

### Feature Toggles

Use feature toggles to enable or disable specific functionality:

```php
'features' => [
    'enable_reviews' => true,
    'enable_analytics' => true,
    'maintenance_mode' => false
]
```

Check if a feature is enabled in your code:

```php
if (getConfig('features.enable_reviews')) {
    // Show review functionality
}
```

## Examples

### Displaying Company Information

```php
<h1><?php echo htmlspecialchars(getConfig('site.title')); ?></h1>
<p><?php echo htmlspecialchars(getConfig('site.tagline')); ?></p>
```

### Using Social Media Links

```php
<div class="social-links">
    <?php if (getConfig('social.facebook')): ?>
    <a href="<?php echo htmlspecialchars(getConfig('social.facebook')); ?>">Facebook</a>
    <?php endif; ?>
</div>
```

## Deployment Process

1. Copy the `config/site_config.php` file to your target environment
2. Update the configuration values for that environment
3. The rest of the application will automatically use the updated values 