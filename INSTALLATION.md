# Installation Guide - Syre Bijouteries Watch Project

This guide will walk you through the complete installation process for the Syre Bijouteries Watch Project.

## System Requirements

- **Server**: Apache 2.4+ or Nginx
- **PHP**: 7.2 or higher
- **MySQL**: 5.7 or higher
- **RAM**: Minimum 512MB
- **Disk Space**: Minimum 200MB
- **Browser**: Modern browser (Chrome, Firefox, Safari, Edge)

## Installation Steps

### Step 1: Clone the Repository

```bash
git clone https://github.com/decodelover/syre_bijouteries.git
cd syre_bijouteries
```

Or if using XAMPP, place the project in:
```
C:\xampp\htdocs\syre_bijouteries\
```

### Step 2: Install Dependencies

Make sure you have Composer installed, then run:

```bash
composer install
```

This will install PHPMailer and other dependencies.

### Step 3: Create Database

#### Using MySQL Command Line:
```bash
mysql -u root -p -e "CREATE DATABASE syre_bijouteries;"
mysql -u root -p syre_bijouteries < database.sql
```

#### Using phpMyAdmin:
1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Create new database: `syre_bijouteries`
3. Import `database.sql` file via Import tab
4. Click Import

### Step 4: Configure Environment

#### Method 1: Copy .env.example
```bash
cp .env.example .env
```

#### Method 2: Manual Configuration
1. Open `includes/config.php`
2. Update the following variables:

```php
// Database Configuration
define('DB_HOST', 'localhost');      // Database host
define('DB_USER', 'root');           // Database username
define('DB_PASS', '');               // Database password
define('DB_NAME', 'syre_bijouteries'); // Database name

// Site Configuration
define('SITE_URL', 'http://localhost/syre_bijouteries');
define('SITE_NAME', 'Syre Bijouteries');
define('SITE_EMAIL', 'admin@syre-bijouteries.com');

// SMTP Configuration (for email)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-app-password');
define('SMTP_FROM', 'noreply@syre-bijouteries.com');
```

### Step 5: Set File Permissions

For Apache/Linux servers:
```bash
chmod 755 uploads/
chmod 755 uploads/products/
chmod 755 uploads/testimonials/
chmod 755 uploads/payment-proofs/
chmod 755 uploads/gallery/
chmod 644 includes/config.php
```

### Step 6: Verify Installation

1. **Check File Uploads Folder**
   - Ensure `uploads/` folder exists and is writable
   - Create if not present:
     ```bash
     mkdir -p uploads/products uploads/testimonials uploads/payment-proofs uploads/gallery
     chmod 755 uploads/
     ```

2. **Test Database Connection**
   - Create a test file: `test-db.php`
   ```php
   <?php
   require 'includes/config.php';
   if ($conn) {
       echo "Database connected successfully!";
   } else {
       echo "Database connection failed!";
   }
   ?>
   ```
   - Access: `http://localhost/syre_bijouteries/test-db.php`
   - Delete after testing

3. **Access the Application**
   - Customer Site: `http://localhost/syre_bijouteries`
   - Admin Panel: `http://localhost/syre_bijouteries/admin`

## First Time Setup

### Create Admin Account

1. Access Admin Panel: `http://localhost/syre_bijouteries/admin`
2. The system should have a default admin user:
   - Email: `admin@syre-bijouteries.com`
   - Password: Check the database or use password reset

### Add Initial Products

1. Login to Admin Panel
2. Navigate to: **Products > Add Product**
3. Fill in product details:
   - Product Name
   - Category
   - Price
   - Description
   - Product Image
4. Click Save

### Configure Email (Optional but Recommended)

To enable email functionality:

1. Obtain Gmail App Password:
   - Enable 2FA on your Gmail account
   - Go to myaccount.google.com/apppasswords
   - Generate a new app password
   - Use this password in config.php

2. Test Email:
   - Go to Admin > Email Templates
   - Send a test email to verify configuration

## Troubleshooting

### Database Connection Issues

**Error: "Access Denied for user 'root'@'localhost'**
- Check MySQL credentials in `config.php`
- Ensure MySQL service is running
- Reset password if forgotten

**Error: "Unknown Database"**
- Verify database was created: `SHOW DATABASES;`
- Re-import `database.sql`

### File Upload Issues

**Error: "Failed to upload file"**
- Check `uploads/` folder permissions
- Ensure enough disk space
- Verify PHP upload size limits in php.ini

### Email Not Sending

**Error: "SMTP Connection Failed"**
- Verify SMTP credentials in `config.php`
- Check firewall settings
- Use Gmail app password (not regular password)
- Enable "Less secure app access" if using Gmail

### Blank Pages

**Error: Shows blank page**
- Check PHP error logs
- Enable error reporting in `config.php`:
  ```php
  error_reporting(E_ALL);
  ini_set('display_errors', 1);
  ```
- Check server error logs

### Session Issues

**Error: "Session expired"**
- Check `session.php` configuration
- Verify `tmp/` folder exists and is writable
- Clear browser cookies

## Post-Installation

### Security Recommendations

1. **Change Default Credentials**
   - Change default admin password immediately
   - Create new admin user if needed

2. **Secure Configuration**
   - Move `includes/config.php` outside root directory (if possible)
   - Set proper file permissions
   - Disable PHP execution in upload folders

3. **Regular Backups**
   - Backup database regularly
   - Backup `uploads/` folder
   - Backup configuration files

4. **Update Dependencies**
   ```bash
   composer update
   ```

### Initial Content

1. **Add Sample Products**
   - Use Admin Panel to add products
   - Upload product images

2. **Configure Website Settings**
   - Admin > Settings
   - Set company information
   - Configure email settings
   - Set payment methods

3. **Create Legal Pages**
   - Add Privacy Policy
   - Add Terms of Use
   - Add Return Policy
   - Add Cookie Policy

## Support

If you encounter issues:

1. Check the [README.md](README.md)
2. Review error logs in `/logs/` or server error log
3. Check database for proper schema
4. Review [Troubleshooting](#troubleshooting) section
5. Create an issue on GitHub

## Next Steps

- [FEATURES_GUIDE.md](FEATURES_GUIDE.md) - Learn about all features
- [QUICK_START_GUIDE.md](QUICK_START_GUIDE.md) - Quick usage guide
- [DESIGN_REFERENCE.md](DESIGN_REFERENCE.md) - UI/UX specifications
