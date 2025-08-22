# 🚀 MarketPlace Application - Cross-Domain Enterprise Online Marketplace

A comprehensive, multi-company marketplace platform that seamlessly integrates products and services from multiple business domains into a unified user experience. Built with modern web technologies and designed for scalability and maintainability.

## 🌟 Project Overview

This marketplace application connects three distinct company websites into a single, cohesive platform where users can:
- Browse products from all participating companies
- Leave reviews and ratings
- Track their activity across the platform
- Access company-specific features and services
- Manage personal Facebook Marketplace listings

## 🏢 Participating Companies

### 1. **TechTrend Innovations** (Company A)
- **Domain**: `techtrendv2saas.infinityfreeapp.com`
- **Focus**: Technology solutions and innovations
- **Features**: Advanced product analytics, user tracking, comprehensive admin dashboard

### 2. **DataSphere Solutions** (Company B)
- **Domain**: `dataspherev2.infinityfreeapp.com`
- **Focus**: Data analytics and business intelligence
- **Features**: Interactive data visualization, advanced analytics services, custom UI themes

### 3. **EdgeHealth SaaS** (Company C)
- **Domain**: `edgeheathsaas.infinityfreeapp.com`
- **Focus**: Healthcare solutions and services
- **Features**: Healthcare-specific product management, specialized user interfaces

### 4. **Main Marketplace Hub**
- **Domain**: `marketplacesaas.infinityfreeapp.com`
- **Focus**: Centralized marketplace with Facebook integration
- **Features**: Unified product browsing, cross-company search, Facebook Marketplace integration

## ✨ Key Features

### 🔐 User Management
- **Unified Authentication**: Single sign-on across all company sites
- **Profile Management**: Comprehensive user profiles with activity tracking
- **Role-Based Access**: Different permission levels for users and administrators

### 🛍️ Product Management
- **Cross-Company Browsing**: View products from all participating companies
- **Advanced Search**: Powerful search with highlighted results and filters
- **Product Analytics**: Detailed insights into product performance and user engagement

### ⭐ Review & Rating System
- **5-Star Rating System**: Rate products on multiple criteria
- **Review Management**: Add, edit, and manage personal reviews
- **Quality Assurance**: Admin moderation and quality control

### 📊 Analytics & Tracking
- **User Activity Tracking**: Monitor user behavior across all sites
- **Visit History**: Track which products and pages users visit
- **Performance Metrics**: Comprehensive analytics for business intelligence

### 🔗 Facebook Marketplace Integration
- **Personal Listings**: Authenticated users can manage Facebook Marketplace products
- **Dedicated Interface**: Specialized Facebook-themed product management
- **Cross-Platform Sync**: Seamless integration with Facebook's ecosystem

### 🎨 Customizable UI
- **Company-Specific Themes**: Each company maintains its unique brand identity
- **Responsive Design**: Mobile-first approach with modern CSS frameworks
- **Interactive Elements**: JavaScript-powered animations and user interactions

## 🛠️ Technology Stack

### Backend
- **PHP 7.4+**: Server-side logic and business rules
- **MySQL 5.7+**: Relational database management
- **PDO & mysqli**: Database connectivity and query execution

### Frontend
- **HTML5**: Semantic markup and structure
- **CSS3**: Modern styling with custom themes
- **JavaScript (ES6+)**: Interactive functionality and animations
- **Bootstrap 5**: Responsive UI framework
- **Chart.js**: Data visualization and analytics

### Infrastructure
- **Apache/Nginx**: Web server support
- **Environment Variables**: Secure configuration management
- **Cross-Domain APIs**: RESTful communication between sites

## 📁 Project Structure

```
MarketPlaceApplication/
├── authservice.infinityfreeapp.com/          # Authentication service
├── dataspherev2.infinityfreeapp.com/         # DataSphere Solutions (Company B)
├── edgeheathsaas.infinityfreeapp.com/        # EdgeHealth SaaS (Company C)
├── marketplacesaas.infinityfreeapp.com/      # Main marketplace hub
├── techtrendv2saas.infinityfreeapp.com/      # TechTrend Innovations (Company A)
└── htdocs/                                   # General web files
```

### Key Directories
- **`config/`**: Database and application configuration
- **`includes/`**: Common PHP functions and utilities
- **`css/`**: Stylesheets and theme files
- **`js/`**: JavaScript functionality and animations
- **`adminportal/`**: Administrative dashboard and tools
- **`user/`**: User profile and activity management
- **`api/`**: RESTful API endpoints for cross-site communication

## 🚀 Quick Start Guide

### Prerequisites
- **PHP**: 7.4 or higher
- **MySQL**: 5.7 or higher
- **Web Server**: Apache or Nginx
- **Extensions**: PDO, mysqli, JSON, cURL

### 1. Database Setup
```bash
# Create the marketplace database
mysql -u [username] -p -e "CREATE DATABASE marketplace;"

# Import the complete schema
mysql -u [username] -p marketplace < marketplacesaas.infinityfreeapp.com/htdocs/00_setup_all.sql
```

### 2. Environment Configuration
Create a `.env` file in each company's root directory:

```env
# Application Settings
APP_ENV=development
APP_URL=http://localhost:8001
APP_TITLE=Company Name

# Database Settings
DB_HOST=localhost
DB_NAME=marketplace
DB_USER=your_username
DB_PASS=your_password
DB_PORT=3306

# Cross-Company URLs
COMPANY_A_URL=http://localhost:8001
COMPANY_B_URL=http://localhost:8002
COMPANY_C_URL=http://localhost:8003
MARKETPLACE_URL=http://localhost:8000
```

### 3. Web Server Configuration
Configure your web server to point to each company's directory:

```apache
# Apache Virtual Host Example
<VirtualHost *:8001>
    DocumentRoot "/path/to/MarketPlaceApplication/techtrendv2saas.infinityfreeapp.com/htdocs"
    ServerName localhost:8001
</VirtualHost>
```

### 4. File Permissions
```bash
# Set appropriate permissions
chmod 755 -R */htdocs/
chmod 644 */htdocs/.env
```

### 5. Test Installation
Visit each company's URL to verify the installation:
- `http://localhost:8000` - Main Marketplace
- `http://localhost:8001` - TechTrend Innovations
- `http://localhost:8002` - DataSphere Solutions
- `http://localhost:8003` - EdgeHealth SaaS

## 🔧 Configuration Options

### Database Configuration
Each company site can have its own database configuration while sharing the same marketplace database for user management and cross-company features.

### API Configuration
Cross-company communication is handled through RESTful APIs with configurable endpoints and timeout settings.

### Theme Customization
Each company maintains its unique visual identity through:
- Custom CSS color schemes
- Company-specific logos and branding
- Tailored user interface elements
- Responsive design adaptations

## 📊 Database Schema

The application uses a unified database with the following key tables:

- **`users`**: User accounts and authentication
- **`company_a_products`**: TechTrend products
- **`company_b_products`**: DataSphere products
- **`company_c_products`**: EdgeHealth products
- **`reviews`**: Product reviews and ratings
- **`user_activity`**: User visit tracking
- **`sales_inquiries`**: Customer inquiries
- **`facebook_products`**: Facebook Marketplace integration

## 🔒 Security Features

- **SQL Injection Prevention**: Prepared statements and parameterized queries
- **XSS Protection**: Input sanitization and output encoding
- **CSRF Protection**: Token-based form validation
- **Session Management**: Secure session handling and timeout
- **Environment Variables**: Sensitive data protection

## 🧪 Testing & Development

### Development Environment
```bash
# Enable error reporting for development
php -S localhost:8000 -t marketplacesaas.infinityfreeapp.com/htdocs/

# Test database connection
php marketplacesaas.infinityfreeapp.com/htdocs/setup_environment.php
```

### Adding Test Data
```bash
# Load sample data for testing
php dataspherev2.infinityfreeapp.com/htdocs/add_test_data.php
```

## 📈 Performance Optimization

- **Database Indexing**: Optimized queries with proper indexing
- **Caching**: Session and data caching strategies
- **CDN Integration**: External resources loaded from CDNs
- **Image Optimization**: Compressed and optimized product images
- **Code Minification**: Minified CSS and JavaScript for production

## 🚀 Deployment

### Production Checklist
- [ ] Disable error reporting and debugging
- [ ] Set secure environment variables
- [ ] Configure SSL certificates
- [ ] Set up database backups
- [ ] Enable caching and optimization
- [ ] Test cross-company integrations
- [ ] Verify Facebook Marketplace integration

### Environment Variables for Production
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
DB_HOST=production-db-host
DB_USER=production-user
DB_PASS=secure-password
```

## 🤝 Contributing

1. **Fork** the repository
2. **Create** a feature branch (`git checkout -b feature/amazing-feature`)
3. **Commit** your changes (`git commit -m 'Add amazing feature'`)
4. **Push** to the branch (`git push origin feature/amazing-feature`)
5. **Open** a Pull Request

### Development Guidelines
- Follow PSR-12 coding standards
- Add comprehensive comments for complex logic
- Test all features before committing
- Update documentation for new features

## 📚 Documentation

- **API Documentation**: See `api/` directories for endpoint documentation
- **Database Schema**: Refer to SQL files for complete database structure
- **Configuration**: Check `config/` directories for setup options
- **Company-Specific**: Each company site has its own README with specific details

## 🐛 Troubleshooting

### Common Issues

#### Database Connection Errors
- Verify database credentials in `.env` file
- Check MySQL service status
- Ensure database exists and is accessible

#### Cross-Company API Issues
- Verify company URLs in environment configuration
- Check network connectivity between servers
- Review API endpoint configurations

#### Facebook Integration Problems
- Verify Facebook app credentials
- Check user authentication status
- Review Facebook API permissions

### Debug Mode
Enable debug mode for troubleshooting:
```php
// In config files
define('DEBUG_MODE', true);
```

## 📄 License

This project is proprietary software. All rights reserved.

## 👥 Team

- **TechTrend Innovations**: Technology solutions and platform architecture
- **DataSphere Solutions**: Analytics and data management
- **EdgeHealth SaaS**: Healthcare domain expertise
- **Marketplace Hub**: Integration and user experience

## 📞 Support

For technical support and questions:
- **Documentation**: Check the README files in each company directory
- **Issues**: Report bugs and feature requests through the project repository
- **Configuration**: Refer to `config/` directories for setup assistance

---

**Built with ❤️ for seamless cross-company collaboration and user experience**

*Last updated: January 2025*
