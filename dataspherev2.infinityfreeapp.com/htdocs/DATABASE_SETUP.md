# Cross-Domain Enterprise Online Marketplace - Database Setup

This document explains how to set up the shared database for the marketplace application that connects all three company sites.

## Prerequisites

- MySQL 5.7+ or MariaDB 10.2+
- Proper database access permissions
- MySQL client or tool like phpMyAdmin

## Database Configuration

Each company site connects to the same database with the following default configuration:

```php
$db_host = "localhost";
$db_name = "marketplace";
$db_user = "root";
$db_pass = "@Gamers7079059sql";
$db_port = 3306;
```

If you need different credentials, update the `db_config.php` file in each company's codebase.

## Setup Instructions

### Option 1: Quick Setup (All Companies)

1. Navigate to the CompanyA-Site-Code directory
2. Connect to your MySQL server:
   ```
   mysql -u root -p
   ```
3. Run the complete setup script:
   ```sql
   SOURCE setup_database_complete.sql;
   ```
   
This will set up the entire database with tables and sample data for all three companies.

### Option 2: Manual Setup (Step by Step)

If you prefer to set up the database in stages:

1. Create the database schema:
   ```sql
   SOURCE setup_sql.sql;
   ```

2. Load products for each company:
   ```sql
   SOURCE setup_products.sql;    -- Company A products
   SOURCE setup_products_b.sql;  -- Company B products
   SOURCE setup_products_c.sql;  -- Company C products
   ```

3. Set up user accounts and basic activity:
   ```sql
   SOURCE setup_users.sql;
   ```

4. Add cross-company relationships:
   ```sql
   SOURCE update_product_references.sql;
   ```

## Copying to Company B and C

After setting up the database, you can use the same database connection for all companies. Simply update the company-specific database configuration files if needed:

1. For Company B: Update `CompanyB-Site-Code/db_config.php` if needed
2. For Company C: Update `CompanyC-Site-Code/db_config.php` if needed

## Default Login Credentials

The following test accounts are available:

- **Admin User**:
  - Username: admin
  - Password: password123

- **Regular Users**: 
  - Username: john_smith, sarah_j, m_williams, emily_b, d_jones
  - Password: password123 (same for all test accounts)

## Database Structure

The marketplace database uses:

- Shared tables: users, companies, reviews, product_visits, user_activity
- Company-specific tables: company_X_products, company_X_sales_inquiries

Each company has its own product table and sales inquiry table, but all share user data and activity tracking.

## Troubleshooting

If you encounter any database connection issues:

1. Verify MySQL server is running
2. Check the credentials in db_config.php
3. Ensure the database 'marketplace' exists
4. Confirm the user has proper permissions

For further assistance, contact the development team. 