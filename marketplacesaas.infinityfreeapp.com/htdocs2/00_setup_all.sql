-- Master setup file for the Cross-Domain Enterprise Online Marketplace
-- This script will set up the entire database by executing all the other scripts in sequence

-- 1. Create database schema and tables
SOURCE 01_create_schema.sql;

-- 2. Insert sample users
SOURCE 02_create_users.sql;

-- 3. Insert products for each company
SOURCE 03_company_a_products.sql;
SOURCE 04_company_b_products.sql;
SOURCE 05_company_c_products.sql;

-- 4. Insert reviews and activity data
SOURCE 06_reviews_and_activity.sql;

-- 5. Insert sales inquiries data
SOURCE 07_sales_inquiries.sql;

-- 6. Create Facebook products table
SOURCE 08_facebook_products.sql;

-- Output completion message
SELECT 'Database setup completed successfully!' AS 'Status';
SELECT NOW() AS 'Setup Completed At'; 