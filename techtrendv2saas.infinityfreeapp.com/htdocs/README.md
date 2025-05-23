# TechTrend Innovations Portal

This repository contains the standalone web portal for TechTrend Innovations (Company A), refactored for independent deployment without dependencies on other company code repositories.

## Configuration for Standalone Deployment

The application has been refactored to centralize all configuration settings to support flexible deployment across different environments (development, staging, production).

### Setting Up Environment Configuration

1. Copy the `.env.example` file to `.env`:
   ```
   cp env.example .env
   ```

2. Edit the `.env` file and update values for your specific environment:
   - Set proper URLs for each environment (no trailing slashes)
   - Configure database connection settings
   - Set API endpoints for external services
   - Configure feature flags as needed

### Key Configuration Files

- **config/site_config.php**: Central configuration file that loads environment variables
- **db_config.php**: Database connection settings (PDO)
- **user_db_config.php**: User database connection settings (mysqli)
- **api_config.php**: API endpoint configuration for cross-service communication

### Cross-Company References

All cross-company references have been updated to use fully qualified URLs:

- Company B: Configured via `COMPANY_B_URL` environment variable
- Company C: Configured via `COMPANY_C_URL` environment variable
- Marketplace: Configured via `MARKETPLACE_URL` environment variable

### Database Configuration

Database connection settings are loaded from environment variables with sensible defaults:

```
DB_HOST=localhost
DB_NAME=marketplace
DB_USER=root
DB_PASS=
DB_PORT=3306
```

## Deployment Instructions

1. **Set up the web server**:
   - Configure Apache/Nginx to point to the project root
   - Ensure PHP 7.4+ is installed with PDO and mysqli extensions

2. **Database setup**:
   - Import the database schema using `setup_database.php`
   - Optionally load test data with `add_test_data.php`

3. **Environment configuration**:
   - Configure the `.env` file as described above
   - For production, ensure secure values are used and development features disabled

4. **File permissions**:
   - Ensure the `uploads` directory is writable by the web server
   - Protect the `.env` file from public access

5. **Test deployment**:
   - Verify all features work correctly after deployment
   - Check cross-company API integrations
   - Test user tracking functionality

## API Integration

The API endpoints for cross-company communication are now configured to use full URLs:

```php
// Example of making API request to Company B
$api_url = getCompanyBApiEndpoint();
$response = file_get_contents($api_url . "?param=value");
```

Instead of directly referencing constants, use the helper functions:

- `getCompanyBApiEndpoint()`: Get the full API endpoint URL for Company B
- `getCompanyCApiEndpoint()`: Get the full API endpoint URL for Company C
- `getApiBaseUrl()`: Get the base API URL for this site
- `getApiTimeout()`: Get configured API timeout value
- `getApiRetries()`: Get configured API retry count

## Maintenance

When updating the application, maintain the configuration separation pattern:

1. Never hardcode URLs, database credentials, or other environment-specific values
2. Always use the configuration helper functions for flexibility
3. Update the `.env.example` file when adding new configuration options

For troubleshooting and advanced configuration options, see the application documentation 