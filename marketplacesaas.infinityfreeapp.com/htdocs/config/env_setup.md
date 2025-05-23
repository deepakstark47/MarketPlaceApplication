# Environment Configuration Guide

This document provides guidance on configuring the Enterprise Marketplace platform for deployment across different environments (development, staging, production).

## Environment Variables

The application now uses environment variables for all configuration settings. This makes it easier to deploy the application to different environments without modifying code.

### Using a .env File

For local development, you can create a `.env` file in the root directory of the MarketPlace folder with the following variables:

```
# Application Settings
APP_ENV=development       # development, staging, production
APP_URL=http://localhost:8013
APP_PATH=
APP_TITLE=Enterprise Marketplace

# Database Settings
DB_HOST=localhost
DB_NAME=marketplace
DB_USER=root
DB_PASS=your_password_here
DB_PORT=3306

# Company URLs
COMPANY_1_URL=http://localhost:8001
COMPANY_2_URL=http://localhost:8002
COMPANY_3_URL=http://localhost:8003

# Feature Flags
ENABLE_REVIEWS=true
ENABLE_TRACKING=true

# Pagination Settings
PRODUCTS_PER_PAGE=9
TOP_PRODUCTS_LIMIT=5

# Contact Information
ADMIN_EMAIL=admin@marketplace.com
```

### Using Server Environment Variables

For production deployments, you should set these variables at the server level:

- Apache: Use SetEnv directives in your virtual host configuration or .htaccess file
- Nginx: Set environment variables in your PHP-FPM configuration
- Docker: Use environment variables in your Docker Compose or Dockerfile
- Cloud Hosting: Most platforms provide a way to set environment variables in their dashboard

## Environment-Specific Configurations

The application behavior changes based on the environment:

- **Development**: Detailed error messages, debug information shown
- **Staging**: Similar to production but may have test data
- **Production**: Error details hidden, optimized for performance

## Database Configuration

Database credentials should never be committed to version control. Always use environment variables for these sensitive values.

## Company URLs

The application connects to three different company systems. The URLs for these systems are configured via environment variables:

- COMPANY_1_URL: TechTrend Innovations site
- COMPANY_2_URL: DataSphere Solutions site
- COMPANY_3_URL: CloudPeak Systems site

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

## Security Considerations

- Never commit .env files or files containing credentials to version control
- Use strong, unique passwords for each environment
- Consider using a secrets management system for production credentials
- Regularly rotate database passwords and other sensitive credentials

## Troubleshooting

If you encounter issues related to configuration:

1. Verify that all required environment variables are set
2. Check for correct database credentials
3. Ensure company URLs are accessible
4. Look for detailed error messages in the error log (only shown in development mode) 