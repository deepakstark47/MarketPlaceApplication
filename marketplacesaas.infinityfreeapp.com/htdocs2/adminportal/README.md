# Marketplace Admin Portal

This is a centralized administration portal for the Cross-Domain Enterprise Online Marketplace. It allows administrators to manage products for all three companies from a single interface.

## Features

- **Dashboard**: Get an overview of the marketplace with statistics and charts
- **Product Management**: Add, edit, and delete products for each company
- **User Management**: View and manage marketplace users
- **Sales Inquiries**: Monitor and respond to sales inquiries across all companies
- **Reports**: Generate and view reports for marketplace activity

## Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache/Nginx)

## Installation

1. Ensure you have set up the marketplace database using the SQL scripts in the `mastersql` directory
2. Place the entire `MarketPlace` directory in your web server's document root
3. Access the admin portal at `http://your-server/MarketPlace/adminportal/`

## Configuration

The admin portal uses the centralized database configuration located at `MarketPlace/config/db_config.php`. Make sure this file contains the correct database connection parameters.

## Login

Use the following admin credentials to log in:

- Username: `admin`
- Password: `password123`

(These credentials are created by the sample data in the database setup scripts)

## Managing Products

1. Log in to the admin portal
2. Click on the "Products" menu item in the navigation
3. Select the company whose products you want to manage
4. Use the interface to:
   - View all existing products
   - Add new products using the "Add New Product" button
   - Edit existing products using the "Edit" button
   - Delete products using the "Delete" button

## Security Notes

- This is a prototype and should be enhanced with additional security measures before being used in production
- Consider implementing:
  - HTTPS encryption
  - IP-based access restrictions
  - Two-factor authentication
  - Activity logging for audit purposes

## Extending the Portal

To add more functionality to the admin portal:

1. Create new PHP files in the `adminportal` directory for additional features
2. Update the navigation menus in `dashboard.php` and other pages to include links to the new features
3. Follow the existing code patterns for consistency

## Troubleshooting

If you encounter issues:

1. Check that the database is properly set up with the scripts from the `mastersql` directory
2. Verify the database connection parameters in `config/db_config.php`
3. Ensure the web server has appropriate permissions to read/write to the directory
4. Check PHP error logs for detailed error messages 