# MarketPlace Central Configuration

This document explains the centralized configuration system for the MarketPlace and its associated company sites. This setup is designed to make deployment to the cloud or different hosting environments easy by providing a single point of configuration.

## Configuration Structure

The MarketPlace project uses a centralized configuration approach where all primary settings are stored in `config/site_config.php`. This central configuration file is referenced by other configuration files to ensure consistency across the application.

### MarketPlace Configuration Files

- `config/site_config.php` - Main configuration file with company URLs and marketplace settings
- `config/db_config.php` - Database configuration that references site_config.php

### Company Sites Configuration

Each company site has its own configuration files that should be updated when deploying:

1. **Company A (TechTrend Innovations)**
   - `CompanyA-Site-Code/config/site_config.php`

2. **Company B (DataSphere Solutions)**
   - `CompanyB-Site-Code/config/site_config.php`

3. **Company C (FutureEdge Health)**
   - `CompanyC-Site-Code/config/site_config.php`

## Deploying to the Cloud

When deploying to the cloud, you need to update the following settings:

### 1. Update MarketPlace Configuration

In `MarketPlace/config/site_config.php`:

```php
// Base URL for marketplace (no trailing slash)
$config['base_url'] = 'https://your-marketplace-domain.com';

// Update company URLs
$config['companies'] = [
    1 => [
        'name' => 'TechTrend Innovations',
        'url' => 'https://techtrend.your-domain.com',
        'description' => 'Leading software development company',
        'logo' => 'images/companies/techtrend_logo.png'
    ],
    2 => [
        'name' => 'DataSphere Solutions',
        'url' => 'https://datasphere.your-domain.com',
        'description' => 'Premier data analytics and solutions provider',
        'logo' => 'images/companies/datasphere_logo.png'
    ],
    3 => [
        'name' => 'FutureEdge Health',
        'url' => 'https://futureedge.your-domain.com',
        'description' => 'Innovative cloud infrastructure and services',
        'logo' => 'images/companies/cloudpeak_logo.png'
    ]
];
```

### 2. Update Database Configuration

If you're using a different database in production, update the database settings in the MarketPlace configuration file or add them if they don't exist:

```php
// Add this to MarketPlace/config/site_config.php
$config['database'] = [
    'host' => 'your-db-host.example.com',
    'name' => 'marketplace_db',
    'user' => 'production_user',
    'pass' => 'secure_password',
    'port' => 3306
];
```

### 3. Update Company Site Configurations

For each company site, update their respective `site_config.php` files:

#### Company A Example:

```php
// CompanyA-Site-Code/config/site_config.php
$config = [
    'site' => [
        'title' => 'TechTrend Innovations',
        // Other site settings
    ],
    'urls' => [
        'base' => 'https://techtrend.your-domain.com', // Update this URL
        'marketplace' => 'https://your-marketplace-domain.com', // Update this URL
        'companyB' => 'https://datasphere.your-domain.com', // Update this URL
        'companyC' => 'https://futureedge.your-domain.com' // Update this URL
    ],
    'database' => [
        'host' => 'your-db-host.example.com',
        'name' => 'marketplace_db',
        'user' => 'production_user',
        'pass' => 'secure_password'
        // Other database settings
    ]
    // Other configuration sections
];
```

## Configuration Versioning

For production environments, consider implementing configuration versioning or environment-specific configurations. You could create a system that loads different configuration files based on the environment (development, staging, production).

## Security Considerations

- **Passwords and API Keys**: Consider using environment variables for sensitive information like database passwords and API keys instead of hardcoding them in configuration files.
- **Access Control**: Ensure that configuration files are not accessible from the web.
- **HTTPS**: Always use HTTPS in production environments.

## Troubleshooting

If you encounter issues after deployment:

1. Check that all URLs in the configuration files are correctly updated
2. Verify database connection details
3. Ensure that the company IDs match across all configuration files
4. Check file permissions on the server 