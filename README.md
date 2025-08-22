# Major Shoes House - E-Commerce Platform

A complete PHP-based e-commerce platform for selling shoes online, featuring both customer-facing and admin management interfaces.

## 🏠 Project Overview

Major Shoes House is a full-featured e-commerce website built with PHP, MySQL, and modern web technologies. The platform provides a seamless shopping experience for customers while offering comprehensive administrative tools for store management.

## ✨ Features

### Customer Features
- **User Registration & Authentication**: Secure user accounts with email verification
- **Product Browsing**: Browse shoes by category, size, and color
- **Shopping Cart**: Add items to cart with size and color selection
- **Checkout System**: Complete purchase process with order tracking
- **User Profile Management**: Update personal information and view order history
- **Real-time Notifications**: Get notified about order updates and promotions
- **Contact System**: Send messages to admin with reply functionality
- **Responsive Design**: Mobile-friendly interface for all devices

### Admin Features
- **Dashboard Analytics**: Real-time sales statistics and order overview
- **Product Management**: Add, edit, and delete products with image uploads
- **Order Management**: Process orders, update status, and view details
- **User Management**: Manage customer accounts and view user data
- **Message Center**: Handle customer inquiries and send replies
- **Sales Reports**: Track revenue, orders, and customer statistics

## 🛠️ Technology Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **UI Framework**: Custom CSS with Font Awesome icons
- **Email**: PHPMailer for email notifications
- **Server**: Apache/Nginx (XAMPP recommended for development)

## 📋 Prerequisites

Before running this project, ensure you have:

- **XAMPP** or similar local server environment
- **PHP 7.4** or higher
- **MySQL 5.7** or higher
- **Apache** web server
- **Web browser** (Chrome, Firefox, Safari, Edge)

## 🚀 Installation & Setup

### 1. Clone the Repository
```bash
git clone <repository-url>
cd E-Commerce-Shoes-Store
```

### 2. Database Setup
1. Start XAMPP and ensure Apache and MySQL services are running
2. Open phpMyAdmin (http://localhost/phpmyadmin)
3. Create a new database named `mejor_shoes_db`
4. Import the database schema:
   ```sql
   -- Run the SQL commands from mejor_shoes_tables.sql
   ```

### 3. Configuration
1. Navigate to `config/db.php`
2. Update database credentials if needed:
   ```php
   $host = 'localhost';
   $dbname = 'mejor_shoes_db';
   $username = 'root';
   $password = ''; // XAMPP default
   ```

### 4. File Permissions
Ensure the following directories have write permissions:
- `uploads/` - For product images
- `admin/` - For admin file operations

### 5. Access the Application
- **Main Site**: http://localhost/E-Commerce-Shoes-Store/
- **User Portal**: http://localhost/E-Commerce-Shoes-Store/user/
- **Admin Panel**: http://localhost/E-Commerce-Shoes-Store/admin/

## 📁 Project Structure

```
E-Commerce-Shoes-Store/
├── admin/                 # Admin panel files
│   ├── dashboard.php     # Admin dashboard
│   ├── products.php      # Product management
│   ├── orders.php        # Order management
│   ├── users.php         # User management
│   └── messages.php      # Message center
├── user/                 # Customer-facing files
│   ├── index.php         # Main user page
│   ├── login.php         # User login
│   ├── register.php      # User registration
│   ├── cart.php          # Shopping cart
│   └── checkout.php      # Checkout process
├── config/
│   └── db.php           # Database configuration
├── assets/
│   └── images/          # Static images
├── uploads/             # User-uploaded files
├── includes/            # PHP includes and libraries
└── videos/              # Video assets
```

## 🗄️ Database Schema

The application uses the following main tables:

- **users** - Customer account information
- **admins** - Admin user accounts
- **products** - Product catalog with details
- **cart** - Shopping cart items
- **orders** - Order information
- **order_items** - Individual items in orders
- **messages** - Customer support messages
- **notifications** - User notifications
- **contact_messages** - Contact form submissions

## 👤 User Guide

### For Customers
1. **Registration**: Create an account at `/user/register.php`
2. **Browsing**: View products on the main page
3. **Shopping**: Add items to cart with size/color selection
4. **Checkout**: Complete purchase with shipping details
5. **Tracking**: Monitor order status in your profile

### For Administrators
1. **Login**: Access admin panel at `/admin/login.php`
2. **Dashboard**: View sales statistics and recent orders
3. **Products**: Manage product catalog (add, edit, delete)
4. **Orders**: Process and update order status
5. **Messages**: Respond to customer inquiries

## 🔧 Customization

### Adding New Features
- **New Product Categories**: Modify the products table and update forms
- **Payment Integration**: Add payment gateway integration in checkout
- **Email Templates**: Customize email notifications in PHPMailer
- **Theme Customization**: Modify CSS files in respective directories

### Configuration Options
- **Email Settings**: Update SMTP configuration in PHPMailer
- **Database**: Modify connection settings in `config/db.php`
- **File Uploads**: Adjust upload limits in PHP configuration

## 🛡️ Security Features

- **Password Hashing**: Secure password storage using PHP password_hash()
- **SQL Injection Prevention**: Prepared statements for all database queries
- **XSS Protection**: Input sanitization and output escaping
- **Session Management**: Secure session handling
- **File Upload Security**: Validation of uploaded files

## 📱 Responsive Design

The application is fully responsive and works on:
- Desktop computers
- Tablets
- Mobile phones
- All modern web browsers

## 🐛 Troubleshooting

### Common Issues

1. **Database Connection Error**
   - Verify XAMPP is running
   - Check database credentials in `config/db.php`
   - Ensure database `mejor_shoes_db` exists

2. **Image Upload Issues**
   - Check `uploads/` directory permissions
   - Verify PHP upload settings in php.ini
   - Ensure file size limits are appropriate

3. **Email Not Working**
   - Configure SMTP settings in PHPMailer
   - Check email server credentials
   - Verify PHP mail functions are enabled

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 👨‍💻 Developer

**Major Shoes House** - E-Commerce Platform
- **Developer**: [Your Name]
- **Contact**: [Your Email]
- **Website**: [Your Website]

## 🙏 Acknowledgments

- Font Awesome for icons
- PHPMailer for email functionality
- XAMPP for local development environment

---

**Note**: This is a development version. For production deployment, ensure proper security measures, SSL certificates, and server hardening are implemented.
