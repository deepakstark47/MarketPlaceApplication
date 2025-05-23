# Database Setup for Company A Website

## Overview

This document explains how the database setup works for the Company A website, which is part of the Cross-Domain Enterprise Online Marketplace.

**IMPORTANT UPDATE:** The database setup has been centralized. All SQL files have been moved to the `/mastersql` directory at the project root level. This ensures all company websites use the same database structure and share data appropriately.

## Centralized Database Structure

All company websites now share a single database with the following key tables:

- `users` - Stores user accounts for the entire marketplace
- `companies` - Company information 
- `company_a_products` - Products specific to Company A
- `company_b_products` - Products specific to Company B
- `company_c_products` - Products specific to Company C
- `reviews` - Customer reviews for all products
- `product_visits` - Tracks user visits to products
- `user_activity` - Tracks general user activity across the marketplace
- Various sales inquiry tables for each company

## Database Setup

To set up the database:

1. Use the centralized setup script in the `/mastersql` directory:
   ```
   mysql -u root -p < ../mastersql/00_setup_all.sql
   ```

2. Alternatively, you can visit `/setup_database.php` in this website, which will:
   - Read SQL files from the `/mastersql` directory
   - Create the database schema and tables
   - Populate the database with sample data

## Database Connection

The file `db_config.php` contains connection parameters for the database. This configuration includes:

- Database server (localhost)
- Database name (marketplace)
- Username and password for database access
- Company ID (1 for Company A)

## Company-Specific Details

- Company A has ID 1 in the database
- Company A's products are stored in the `company_a_products` table
- Company A's sales inquiries are stored in the `company_a_sales_inquiries` table

## Relationship with Other Company Websites

- All company websites share user accounts, allowing users to browse all sites with a single login
- Each company has its own product tables but shares the review and tracking systems
- The centralized database approach enables features like:
  - Cross-company product recommendations
  - Consolidated user profiles
  - Marketplace-wide analytics
  - Unified administration through the MarketPlace admin portal

## Admin Access

A centralized administration portal is available at `/MarketPlace/adminportal/` that provides:
- Product management for all companies
- User account management
- Report generation
- Analytics dashboards

## Troubleshooting

If you encounter database issues:

1. Verify database connection parameters in `db_config.php`
2. Check that all SQL files are present in the `/mastersql` directory
3. Ensure your MySQL server is running
4. Try running the setup script directly: `mysql -u root -p < ../mastersql/00_setup_all.sql` 