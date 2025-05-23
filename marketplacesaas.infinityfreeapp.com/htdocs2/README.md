# Cross-Domain Enterprise Online Marketplace

This is a unified marketplace that connects products and services from three different company websites into a single platform. Users can browse products from all companies, leave reviews, track their activity, and view top products based on various criteria.

## Features

- **User Management**
  - User registration and login
  - User profile management
  - Password change functionality

- **Product Browsing**
  - View products from all companies
  - View products by specific company
  - Product search with highlighted results
  - Product detail pages

- **Review System**
  - Add reviews for products
  - Rate products on a 5-star scale
  - View and manage personal reviews

- **Activity Tracking**
  - Track product visits
  - View personal visit history

- **Top Products**
  - Display top-rated products
  - Display most visited products
  - Display newest products

- **Sales Inquiries**
  - Contact sales for specific products
  - Send inquiries directly to companies

- **Facebook Marketplace Integration**
  - Add and manage personal Facebook Marketplace listings 
  - Dedicated Facebook-themed page
  - Track and manage your Facebook product listings
  - Available exclusively to authenticated users

## Setup Instructions

### Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Web server (Apache or Nginx)

### Database Setup

1. Create a MySQL database named `marketplace`
2. Import the SQL schema from the `mastersql` directory:

```bash
mysql -u [username] -p marketplace < mastersql/01_create_schema.sql
mysql -u [username] -p marketplace < mastersql/02_create_users.sql
mysql -u [username] -p marketplace < mastersql/03_company_a_products.sql
mysql -u [username] -p marketplace < mastersql/04_company_b_products.sql
mysql -u [username] -p marketplace < mastersql/05_company_c_products.sql
mysql -u [username] -p marketplace < mastersql/06_reviews_and_activity.sql
mysql -u [username] -p marketplace < mastersql/07_sales_inquiries.sql
mysql -u [username] -p marketplace < mastersql/08_facebook_products.sql
```

Alternatively, you can use the master setup file:

```bash
mysql -u [username] -p marketplace < mastersql/00_setup_all.sql
```

### Configuration

1. The application now uses environment variables for configuration. You have two options:

   a. **Using Environment Variables**:
      - Set environment variables in your system or web server
      - See `config/env_setup.md` for required variables

   b. **Using a .env File** (recommended for development):
      - Create a .env file in the MarketPlace root directory
      - Use this template and modify values as needed:

      ```
      # Application Settings
      APP_ENV=development
      APP_URL=http://localhost:8013
      APP_PATH=
      APP_TITLE=Enterprise Marketplace

      # Database Settings
      DB_HOST=localhost
      DB_NAME=marketplace
      DB_USER=your_mysql_username
      DB_PASS=your_mysql_password
      DB_PORT=3306

      # Company URLs
      COMPANY_1_URL=http://localhost:8001
      COMPANY_2_URL=http://localhost:8002
      COMPANY_3_URL=http://localhost:8003
      ```

2. Run the environment validation script to verify your configuration:
   ```
   php setup_environment.php
   ```

3. For production deployment, see `.htaccess.example` for an example of setting environment variables in Apache.

### Web Server Setup

1. Configure your web server to point to the `MarketPlace` directory.
2. Make sure PHP is enabled.
3. Visit the site in your browser (e.g., http://localhost/MarketPlace/).

## Directory Structure

- `auth/` - User authentication (login, register, logout)
- `config/` - Database and application configuration
- `css/` - CSS stylesheets
- `includes/` - Common PHP includes (navbar, footer, functions)
- `user/` - User profile and history pages
- `adminportal/` - Admin dashboard (for managing products and users)

## Integration with Company Sites

This marketplace integrates with three company websites:

1. Company A (`CompanyA-Site-Code`)
2. Company B (`CompanyB-Site-Code`)
3. Company C (`CompanyC-Site-Code`)

Users can browse products from all three companies in a unified interface, and navigate to the individual company sites when needed. Additionally, authenticated users can list their own Facebook Marketplace products within the site.

## Technologies Used

- PHP for server-side logic
- MySQL for database
- Bootstrap 5 for responsive UI
- HTML/CSS for frontend
- JavaScript for interactive elements

## User Roles

- **Regular Users**: Can browse products, leave reviews, submit sales inquiries, and manage Facebook product listings
- **Admin Users**: Have access to the admin portal for managing products, users, and reviews

## Project Requirements

This project satisfies the following requirements:

1. Creation of a user for the whole marketplace
2. Tracking of where the user has visited within the marketplace
3. Ability for the user to add a review and rating for any product/service offered in the marketplace
4. Presentation of the top five products/services in each member company
5. Presentation of the top five products/services in the whole marketplace 
6. Facebook Marketplace integration for authenticated users to list their products 