# Environment Configuration Guide for TechTrend Innovations

This document provides guidance on configuring the TechTrend Innovations (Company A) platform for deployment across different environments (development, staging, production).

## Environment Variables

The application now uses environment variables for all configuration settings. This makes it easier to deploy the application to different environments without modifying code.

### Using a .env File

For local development, you can create a `.env` file in the root directory of the CompanyA-Site-Code folder with the following variables:

```
# Application Settings
APP_ENV=development       # development, staging, production

# Site Information
SITE_TITLE=TechTrend Innovations
SITE_TAGLINE=Leading software development company
SITE_DESCRIPTION=Innovation and excellence in software development
COMPANY_ID=1
SITE_LOGO=images/logo.png
SITE_FAVICON=images/favicon.ico
SITE_EMAIL=info@techtrend.example.com
SITE_PHONE=+1 (555) 123-4567
SITE_ADDRESS=123 Tech Blvd, Silicon Valley, CA 94025

# URLs Configuration
BASE_URL=http://localhost:8001
MARKETPLACE_URL=http://localhost:8013
COMPANY_B_URL=http://localhost:8002
COMPANY_C_URL=http://localhost:8003
API_URL=http://localhost:8001/api

# Database Settings
DB_HOST=localhost
DB_NAME=marketplace
DB_USER=root
DB_PASS=your_password_here
DB_PORT=3306
DB_PRODUCTS_TABLE=company_a_products
DB_REVIEWS_TABLE=reviews
DB_VISITS_TABLE=product_visits
DB_INQUIRIES_TABLE=company_a_sales_inquiries

# Feature Toggles
ENABLE_REVIEWS=true
ENABLE_ANALYTICS=true
ENABLE_SALES_INQUIRIES=true
MAINTENANCE_MODE=false

# Pagination Settings
PRODUCTS_PER_PAGE=6
TOP_PRODUCTS_LIMIT=3

# Social Media Links
SOCIAL_FACEBOOK=https://facebook.com/techtrend
SOCIAL_TWITTER=https://twitter.com/techtrend
SOCIAL_LINKEDIN=https://linkedin.com/company/techtrend
SOCIAL_INSTAGRAM=https://instagram.com/techtrend

# API Settings
API_TIMEOUT=30
API_RETRIES=3

# API Endpoints
COMPANY_B_SAMPLE_ENDPOINT=sample_api_data.php?company=b
COMPANY_C_SAMPLE_ENDPOINT=sample_api_data.php?company=c
COMPANY_B_PROD_ENDPOINT=/api/users.php?api=users
COMPANY_C_PROD_ENDPOINT=/api/users.php?api=users
```

### Using Server Environment Variables

For production deployments, you should set these variables at the server level:

- Apache: Use SetEnv directives in your virtual host configuration or .htaccess file
- Nginx: Set environment variables in your PHP-FPM configuration
- Docker: Use environment variables in your Docker Compose or Dockerfile
- Cloud Hosting: Most platforms provide a way to set environment variables in their dashboard

## Environment-Specific Configurations

The application behavior changes based on the environment:

- **Development**: Detailed error messages, debug information shown, uses sample API data
- **Staging**: Similar to production but may have test data
- **Production**: Error details hidden, optimized for performance, uses live API endpoints

## Database Configuration

Database credentials should never be committed to version control. Always use environment variables for these sensitive values.

## Integration with Other Companies

The application connects with the marketplace and other company systems. The URLs for these systems are configured via environment variables:

- BASE_URL: URL for this site (TechTrend Innovations)
- MARKETPLACE_URL: URL for the central marketplace
- COMPANY_B_URL: URL for DataSphere Solutions (Company B)
- COMPANY_C_URL: URL for CloudPeak Systems (Company C)

## Setting Up Different Environments

1. **Local Development**:
   - Copy the template above to a .env file
   - Use localhost URLs and development settings

2. **Staging**:
   - Set APP_ENV=staging
   - Use staging server URLs and database credentials
   - Enable appropriate feature flags for testing

3. **Production**:
   - Set APP_ENV=production
   - Use production URLs and secure database credentials
   - Set appropriate feature flags for live environment
   - Use HTTPS for all URLs

## Security Considerations

- Never commit .env files or files containing credentials to version control
- Use strong, unique passwords for each environment
- Consider using a secrets management system for production credentials
- Regularly rotate database passwords and other sensitive credentials

## Configuration Files

The new environment-based configuration system uses these key files:

1. `config/site_config.php`: Central configuration file that loads environment variables
2. `db_config.php`: Database configuration using PDO
3. `user_db_config.php`: Database configuration for user-related functions (legacy support)
4. `api_config.php`: API endpoint configuration for integration with other companies

All these files now use environment variables with fallback to default values for maximum flexibility.

## Troubleshooting

If you encounter issues related to configuration:

1. Verify that all required environment variables are set
2. Check for correct database credentials
3. Ensure company URLs are accessible
4. Look for detailed error messages in the error log (only shown in development mode) 