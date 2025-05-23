# Environment Configuration Guide for FutureEdge Health

This document provides guidance on configuring the FutureEdge Health (Company C) platform for deployment across different environments (development, staging, production).

## Environment Variables

The application now uses environment variables for all configuration settings. This makes it easier to deploy the application to different environments without modifying code.

### Using a .env File

For local development, you can create a `.env` file in the root directory of the CompanyC-Site-Code folder with the following variables:

```
# Application Settings
APP_ENV=development       # development, staging, production

# Site Information
SITE_TITLE=FutureEdge Health
COMPANY_NAME=FutureEdge Health
COMPANY_DESCRIPTION=Transforming healthcare through innovative technology and AI-powered solutions
COMPANY_ID=3
COMPANY_LOGO=images/company_logo.png
COMPANY_SLOGAN=Advanced Healthcare Technology Solutions
COMPANY_FOUNDING_YEAR=2020
SITE_PATH=/CompanyC-Site-Code

# URLs Configuration
BASE_URL=http://localhost:8003
MARKETPLACE_URL=http://localhost:8005
MARKETPLACE_NAME=Enterprise Marketplace
MARKETPLACE_LOGO=images/marketplace_logo.png
COMPANY_A_URL=http://localhost:8001
COMPANY_B_URL=http://localhost:8002

# Database Settings
DB_HOST=localhost
DB_NAME=marketplace
DB_USER=root
DB_PASS=your_password_here
DB_PORT=3306

# Feature Toggles
ENABLE_REVIEWS=true
ENABLE_TRACKING=true
MAINTENANCE_MODE=false

# Tracking Settings
TRACKING_SKIP_PAGES=login.php,logout.php,register.php,user_test.php

# Admin Settings
ADMIN_USERNAME=admin
ADMIN_PASSWORD=admin123
ADMIN_EMAIL=admin@futureedgehealth.com
ADMIN_ITEMS_PER_PAGE=10
ADMIN_USERS_FILE_PATH=/path/to/users.txt

# Pagination Settings
PRODUCTS_PER_PAGE=9
TOP_PRODUCTS_LIMIT=5

# Social Media Links
SOCIAL_FACEBOOK=https://facebook.com/futureedgehealth
SOCIAL_TWITTER=https://twitter.com/futureedgehealth
SOCIAL_LINKEDIN=https://linkedin.com/company/futureedge-health
SOCIAL_INSTAGRAM=https://instagram.com/futureedgehealth

# Contact Information
CONTACT_ADDRESS=789 Health Tech Blvd, San Francisco, CA
CONTACT_PHONE=+1 (800) 555-HEAL
CONTACT_EMAIL=inquiries@futureedgehealth.com

# API Settings
API_TIMEOUT=30
API_RETRIES=3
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

- BASE_URL: URL for this site (FutureEdge Health)
- MARKETPLACE_URL: URL for the central marketplace
- COMPANY_A_URL: URL for FutureEdge Health (Company A)
- COMPANY_B_URL: URL for DataSphere Solutions (Company B)

## Setting Up Different Environments

1. **Local Development**:
   - Create a .env file based on the example above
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