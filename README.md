# Syre Bijouteries Hair Project

A comprehensive e-commerce platform for hair and jewelry products with advanced features including product management, order processing, payment integration, and user account management.

## 🌟 Features

### For Customers
- 🛍️ **Product Catalog** - Browse and search through hair and jewelry products
- 🛒 **Shopping Cart** - Add/remove products with real-time updates
- 💳 **Secure Checkout** - Multi-step checkout process with order confirmation
- 👤 **User Accounts** - Register, login, and manage user profiles
- 📦 **Order Tracking** - View order history and track order status
- ❤️ **Wishlist** - Save favorite products for later
- 💬 **Testimonials** - Read and write product reviews
- 📧 **Newsletter** - Subscribe to promotional emails
- 🔔 **Notifications** - Get updates on orders and promotions

### For Administrators
- 📊 **Dashboard** - Monitor sales, orders, and system activity
- 📦 **Product Management** - Add, edit, and delete products
- 📋 **Order Management** - View, update, and manage order statuses
- 👥 **User Management** - Manage customer accounts and roles
- 💰 **Payment Management** - Track and verify payment submissions
- 📨 **Email Templates** - Customize notification emails
- 📰 **Newsletter Management** - Create and send newsletters
- 📝 **Testimonial Approval** - Review and approve customer testimonials
- 💬 **Message Handling** - Respond to customer inquiries
- 📈 **Reports & Analytics** - View sales reports and activity logs
- ⚙️ **Settings** - Configure website settings and preferences

## 🚀 Quick Start

### Prerequisites
- PHP 7.2 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Composer (for dependency management)

### Installation

1. **Clone the repository**
   ```bash
   git clone https://github.com/decodelover/syre_bijouteries.git
   cd syre_bijouteries
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Setup Database**
   ```bash
   # Import the database schema
   mysql -u root -p -e "CREATE DATABASE syre_bijouteries;"
   mysql -u root -p syre_bijouteries < database.sql
   ```

4. **Configure Environment**
   ```bash
   # Copy and edit the configuration file
   cp .env.example .env
   # Edit .env with your database credentials and settings
   ```

5. **Set Folder Permissions**
   ```bash
   chmod 755 uploads/
   chmod 755 assets/
   ```

6. **Access the Application**
   - Customer Site: `http://localhost/hairProject`
   - Admin Panel: `http://localhost/hairProject/admin`

### Default Admin Credentials
- Email: `admin@syre-bijouteries.com`
- Password: Check the database or administration documentation

## 📁 Project Structure

```
syre_bijouteries/
├── admin/                 # Admin panel pages
│   ├── index.php         # Admin dashboard
│   ├── products.php      # Manage products
│   ├── orders.php        # Manage orders
│   ├── users.php         # Manage customers
│   └── includes/         # Admin templates
├── user/                 # User profile pages
│   ├── dashboard.php     # User dashboard
│   ├── orders.php        # User order history
│   └── profile.php       # User profile settings
├── ajax/                 # AJAX endpoints
│   ├── add_to_cart.php
│   └── add_to_wishlist.php
├── includes/             # Shared PHP includes
│   ├── config.php        # Database configuration
│   ├── functions.php     # Utility functions
│   ├── session.php       # Session management
│   └── mailer.php        # Email functionality
├── assets/               # Static files
│   ├── css/             # Stylesheets
│   ├── js/              # JavaScript files
│   └── images/          # Images directory
├── uploads/             # User uploads (products, testimonials, proofs)
├── PHPMailer/           # Email library
├── legal/               # Legal pages (privacy, terms, etc.)
├── index.php            # Homepage
├── products.php         # Product listing
├── cart.php             # Shopping cart
├── checkout.php         # Checkout page
└── database.sql         # Database schema
```

## 🔐 Security Features

- **Password Hashing** - Secure password encryption
- **Session Management** - Secure session handling
- **Input Validation** - Protect against SQL injection
- **CSRF Protection** - Cross-site request forgery prevention
- **Email Verification** - Verify user email addresses
- **Payment Verification** - Secure payment processing with proof verification

## 💻 Technology Stack

- **Backend**: PHP 7.2+
- **Database**: MySQL 5.7+
- **Frontend**: HTML5, CSS3, JavaScript
- **Email**: PHPMailer
- **Payment**: Manual payment with image proof verification

## 📧 Email Configuration

The system uses PHPMailer for sending emails. Configure the following in `includes/config.php`:

```php
// SMTP Configuration
SMTP_HOST = 'smtp.gmail.com'
SMTP_PORT = 587
SMTP_USER = 'your-email@gmail.com'
SMTP_PASS = 'your-app-password'
```

## 🛠️ Development

### Adding New Features
1. Create feature branch: `git checkout -b feature/your-feature`
2. Make changes and commit: `git commit -m "Add your feature"`
3. Push to GitHub: `git push origin feature/your-feature`
4. Create a Pull Request

### Database Migrations
- Update `database.sql` with schema changes
- Document changes in migration comments

## 📝 Documentation

- [Installation Guide](INSTALLATION.md) - Detailed setup instructions
- [Features Guide](FEATURES_GUIDE.md) - Comprehensive feature documentation
- [Quick Start Guide](QUICK_START_GUIDE.md) - Get started quickly
- [Design Reference](DESIGN_REFERENCE.md) - Design specifications
- [Upgrade Summary](UPGRADE_SUMMARY.md) - Version upgrade information

## 🐛 Bug Reports & Support

Found a bug? Please create an issue on GitHub with:
- Detailed description of the bug
- Steps to reproduce
- Expected vs actual behavior
- Screenshots if applicable

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👥 Contributors

- **Lead Developer**: @decodelover
- **Contributors**: See GitHub Contributors page

## 🙏 Acknowledgments

- PHPMailer for email functionality
- Bootstrap for responsive design
- All contributors and users for their support

## 📞 Contact

For inquiries or support, please contact:
- Email: support@syre-bijouteries.com
- GitHub: [@decodelover](https://github.com/decodelover)

---

**Last Updated**: February 2026  
**Version**: 1.0.0  
**Status**: Active Development
