# DataSphere Solutions - Company B Website

This is the codebase for DataSphere Solutions, a premier data analytics and solutions provider that is part of the Cross-Domain Enterprise Online Marketplace project.

## Company Overview

DataSphere Solutions specializes in:
- Advanced data analytics and business intelligence
- Data integration and warehousing
- Predictive analytics and machine learning
- Data visualization and reporting
- Data governance and security

## UI Customization

DataSphere Solutions features a distinctive purple and teal color scheme, with the following brand elements:
- Primary color: `#5a287d` (Deep purple)
- Secondary color: `#0bbcd0` (Teal)
- Accent color: `#a04ffb` (Bright purple)
- Font: Montserrat (replaces Poppins used by Company A)
- Brand icon: `<i class="fas fa-chart-bar"></i>` 

## Technical Details

### Database Configuration

This site uses the shared marketplace database with the following settings:
- Company ID: 2 (identifies DataSphere Solutions in the database)
- Product table: `company_b_products`
- Sales inquiries table: `company_b_sales_inquiries`

### Key Files Customized

- `db_config.php`: Updated with Company B's ID (2)
- `product_service.php`: Modified to use Company B's product and sales tables
- `css/styles.css`: Customized with DataSphere's color scheme and UI elements
- `navbar.php`: Updated with custom navigation and dropdown menus
- `footer.php`: Updated with DataSphere branding and contact info
- `index.php`: Completely redesigned with data analytics-focused content
- `contacts.txt`: Updated with DataSphere contact information

### Enhanced Features

#### Data Visualization
- Interactive chart displays using Chart.js in the homepage
- Multiple chart types (bar, line, pie) with dynamic data
- Animated transitions between chart states
- Real-time metric updates when chart type changes

#### Advanced UI & CSS
- Enhanced CSS animations and transitions (theme-enhancements.css)
- Refined shadows, gradients, and hover effects
- Professional form controls and custom styling
- Responsive design for all screen sizes
- Custom tooltips, badges, and alerts

#### Admin Dashboard
- Comprehensive admin analytics dashboard
- Visual representation of key business metrics
- Sales performance tracking and product analytics
- User demographics and site statistics
- Interactive data filtering and visualization

#### Analytics Services
- Custom analytics_service.php for advanced data retrieval
- Product performance and trend analysis
- User demographics and behavior tracking
- Conversion funnel visualization
- Related products analysis and recommendations

#### Product Analytics
- Detailed product-specific analytics page
- Performance metrics and trend analysis
- Demographic data about product visitors
- Conversion rate and sales funnel analysis
- Related products interest visualization

### Shared Resources

The following shared resources are maintained across all company sites:
- User authentication system
- Review and rating system
- Product visit tracking
- User activity logging

## Setup Instructions

1. Ensure the marketplace database is set up using the SQL scripts in CompanyA-Site-Code
2. Place this codebase in a web server with PHP and MySQL support
3. Access the site via browser at the configured URL

## Dependencies

- PHP 7.4+
- MySQL 5.7+
- Chart.js (included via CDN)
- Font Awesome (included via CDN)
- Google Fonts (Montserrat)

## Credits

DataSphere Solutions is part of the Cross-Domain Enterprise Online Marketplace project.

Copyright © 2025 DataSphere Solutions 