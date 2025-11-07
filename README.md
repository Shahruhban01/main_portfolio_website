# 🚀 Personal Portfolio Website

A modern, full-featured personal portfolio website built with PHP, MySQL, and vanilla JavaScript. Features a complete Content Management System (CMS), blog platform, visitor analytics, and role-based access control (RBAC).

![Portfolio Banner](/_nuxt/img/banner.png)

## ✨ Features

### Frontend
- 🎨 **Modern UI Design** - Clean, responsive, and professional interface
- 📱 **Fully Responsive** - Works seamlessly on desktop, tablet, and mobile
- 🎯 **Portfolio Showcase** - Dynamic works/projects gallery
- 📝 **Blog System** - WordPress-style blog with categories and tags
- ⚡ **Skills Display** - Organized technical skills with icons
- 📊 **Visitor Counter** - Real-time visitor statistics
- 🔍 **SEO Optimized** - Meta tags, structured data, and clean URLs
- 🌙 **Dark/Light Mode** - Theme toggle (if implemented)

### Backend (Admin Panel)
- 🔐 **Authentication System** - Secure login with session management
- 👥 **User Management** - Complete CRUD for users
- 🎭 **Role-Based Access Control (RBAC)** - Roles and permissions management
- 📁 **Works Management** - Add, edit, delete portfolio projects
- ✍️ **Blog Management** - Full-featured blog CMS with rich text editor
- 📂 **Category & Tags** - Organize content efficiently
- ⚡ **Skills Management** - Dynamic skills with proficiency levels
- 📊 **Analytics Dashboard** - Visitor tracking and statistics
- 📝 **Activity Logs** - Track all user actions
- ⚙️ **Settings** - Site configuration management

## 🛠️ Tech Stack

### Frontend
- HTML5, CSS3, JavaScript
- Responsive Grid & Flexbox
- Custom CSS animations
- Vanilla JavaScript (no frameworks)

### Backend
- **PHP 7.4+** - Server-side scripting
- **MySQL 5.7+** - Database management
- **PDO** - Database abstraction layer
- **Apache** - Web server with mod_rewrite

### Libraries & Tools
- **TinyMCE** - Rich text editor for blog posts
- **Chart.js** - Analytics visualization
- **Font Awesome** - Icons (optional)

## 📋 Prerequisites

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache with mod_rewrite enabled
- Composer (optional, for future dependencies)

## 🚀 Installation

### 1. Clone the Repository

```
git clone https://github.com/shahruhban01/portfolio-website.git
cd portfolio-website
```

### 2. Database Setup

Create a MySQL database:

```
CREATE DATABASE portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Import the database schema:

```
mysql -u your_username -p portfolio_db < database/schema.sql
```

Or import using phpMyAdmin:
1. Open phpMyAdmin
2. Create a new database named `portfolio_db`
3. Import `database/schema.sql`

### 3. Configure Database Connection

Edit `config/Database.php` with your credentials:

```
private $host = 'localhost';
private $db_name = 'portfolio_db';
private $username = 'your_username';
private $password = 'your_password';
```

### 4. Set Up .htaccess

Update `RewriteBase` in `.htaccess` based on your installation:

```
# For root installation
RewriteBase /

# For subdirectory installation
RewriteBase /your-folder/
```

### 5. Configure Apache (XAMPP/WAMP)

Enable mod_rewrite:

**Windows (XAMPP):**
1. Edit `C:\xampp\apache\conf\httpd.conf`
2. Uncomment: `LoadModule rewrite_module modules/mod_rewrite.so`
3. Find `<Directory "C:/xampp/htdocs">` and set `AllowOverride All`
4. Restart Apache

**Linux:**
```
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### 6. Set File Permissions

```
# Linux/Mac
chmod 755 -R ./
chmod 777 uploads/
chmod 777 logs/

# Or use your file manager to set write permissions
```

### 7. Access the Website

- **Frontend**: `http://localhost/your-folder/`
- **Admin Panel**: `http://localhost/your-folder/admin/`

**Default Admin Credentials:**
- Username: `admin`
- Password: `Admin@123`

⚠️ **Important:** Change the default password immediately after first login!

## 📁 Project Structure

```
portfolio-website/
├── admin/                      # Admin panel
│   ├── assets/                # Admin CSS/JS
│   ├── includes/              # Reusable components
│   │   ├── auth_middleware.php
│   │   ├── header.php
│   │   └── sidebar.php
│   ├── index.php              # Dashboard
│   ├── login.php              # Admin login
│   ├── users.php              # User management
│   ├── roles.php              # Roles & permissions
│   ├── works.php              # Portfolio management
│   ├── blog_posts.php         # Blog management
│   ├── skills.php             # Skills management
│   └── analytics.php          # Visitor analytics
├── blog/                      # Blog frontend
│   ├── index.php              # Blog listing
│   └── post.php               # Single post
├── classes/                   # PHP classes
│   ├── Auth.php               # Authentication
│   ├── Blog.php               # Blog functionality
│   ├── Works.php              # Portfolio works
│   ├── Skills.php             # Skills management
│   └── VisitorCounter.php     # Analytics
├── config/                    # Configuration
│   └── Database.php           # Database connection
├── uploads/                   # User uploads
├── _nuxt/                     # Assets (images, CSS, JS)
│   └── img/                   # Images
├── .htaccess                  # Apache config
├── index.php                  # Homepage
└── README.md                  # This file
```

## 🔐 Security Features

- ✅ **Password Hashing** - bcrypt with cost factor 12
- ✅ **SQL Injection Prevention** - PDO prepared statements
- ✅ **XSS Protection** - Output escaping with htmlspecialchars
- ✅ **CSRF Protection** - Session-based tokens
- ✅ **Login Rate Limiting** - Prevents brute force attacks
- ✅ **Account Lockout** - After multiple failed attempts
- ✅ **Secure Sessions** - HttpOnly and secure cookies
- ✅ **File Protection** - Sensitive files hidden via .htaccess
- ✅ **Activity Logging** - Track all user actions

## 📊 Database Schema

### Core Tables
- `users` - User accounts
- `roles` - User roles
- `permissions` - System permissions
- `role_permissions` - Role-permission mapping
- `user_roles` - User-role mapping
- `activity_logs` - User activity tracking

### Content Tables
- `works` - Portfolio projects
- `blog_posts` - Blog articles
- `blog_categories` - Blog categories
- `blog_tags` - Blog tags
- `blog_post_tags` - Post-tag mapping
- `skills` - Technical skills

### Analytics Tables
- `visitors` - Visitor tracking
- `page_views` - Page view logs
- `site_stats` - Aggregated statistics

## 🎯 Features in Detail

### Authentication System
- Secure login/logout
- Remember me functionality
- Password reset (email required)
- Session management
- Failed login tracking
- Account lockout after multiple failed attempts

### Role-Based Access Control
- Multiple user roles (Super Admin, Admin, Editor, Viewer)
- Granular permissions
- Easy role assignment
- Permission inheritance

### Blog System
- Rich text editor (TinyMCE)
- Categories and tags
- Featured posts
- Reading time calculation
- View counter
- SEO meta tags
- Related posts
- Search functionality
- Pagination

### Portfolio Management
- Image uploads
- Project descriptions
- External links (GitHub, live demo)
- Tag system
- Display order control

### Analytics
- Unique visitor tracking
- Page view statistics
- Device/browser detection
- Referrer tracking
- Daily/monthly reports
- Visual charts

## 🔧 Configuration

### Site Settings
Edit via Admin Panel → Settings or directly in `config/settings.json`:

```
{
  "site_name": "Your Name - Portfolio",
  "site_description": "Personal Portfolio Website",
  "site_email": "your@email.com",
  "maintenance_mode": false,
  "items_per_page": 10,
  "timezone": "UTC"
}
```

### Email Configuration (Optional)
For password reset and notifications, configure SMTP in `config/email.php`

## 🚢 Deployment

### Deploy to Shared Hosting

1. **Upload Files**
   - Use FTP/SFTP to upload all files
   - Maintain directory structure

2. **Import Database**
   - Export database from local: `mysqldump -u root -p portfolio_db > backup.sql`
   - Import to hosting via phpMyAdmin or SSH

3. **Update Configuration**
   - Edit `config/Database.php` with hosting credentials
   - Update `.htaccess` RewriteBase if needed

4. **Set Permissions**
   ```
   chmod 755 -R public_html/
   chmod 777 uploads/
   chmod 666 config/settings.json
   ```

5. **Test Everything**
   - Check frontend
   - Test admin login
   - Verify database connection

### Deploy to VPS (Linux)

```
# Install LAMP stack
sudo apt update
sudo apt install apache2 mysql-server php libapache2-mod-php php-mysql

# Enable Apache modules
sudo a2enmod rewrite
sudo systemctl restart apache2

# Clone repository
cd /var/www/html
sudo git clone https://github.com/yourusername/portfolio.git

# Set permissions
sudo chown -R www-data:www-data portfolio/
sudo chmod -R 755 portfolio/

# Configure database
mysql -u root -p
CREATE DATABASE portfolio_db;
USE portfolio_db;
SOURCE /var/www/html/portfolio/database/schema.sql;
```

## 📝 Usage

### Adding a New Blog Post

1. Login to Admin Panel
2. Navigate to **Blog Posts** → **Add New**
3. Fill in title, content, excerpt
4. Select category and tags
5. Add featured image (optional)
6. Set status to "Published"
7. Click "Publish"

### Adding Portfolio Work

1. Go to **Works** → **Add New**
2. Upload project image
3. Add title and description
4. Set external links
5. Add relevant tags
6. Set display order
7. Click "Save"

### Managing Users

1. Navigate to **Users** → **Add User**
2. Set username, email, password
3. Assign roles
4. Save user

### Viewing Analytics

1. Go to **Analytics**
2. View visitor statistics
3. Check device/browser breakdown
4. See daily visitor charts

## 🐛 Troubleshooting

### Login Not Working
- Check database connection
- Verify user exists: `SELECT * FROM users WHERE username='admin'`
- Run debug script: `debug_auth.php`

### URL Rewriting Not Working
- Ensure mod_rewrite is enabled
- Check `.htaccess` exists and is readable
- Verify `AllowOverride All` in Apache config

### Database Connection Error
- Verify credentials in `config/Database.php`
- Check MySQL service is running
- Ensure database exists

### Session Issues
- Check PHP session directory permissions
- Verify session.save_path in php.ini
- Clear browser cookies

## 🔄 Updates & Maintenance

### Backup Database
```
mysqldump -u username -p portfolio_db > backup_$(date +%Y%m%d).sql
```

### Clear Old Logs
```
# Clear logs older than 30 days
DELETE FROM activity_logs WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY);
```

### Update Statistics
Statistics are updated automatically. To manually recalculate:
```
UPDATE site_stats SET 
  total_visitors = (SELECT COUNT(DISTINCT ip_address) FROM visitors);
```

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. Fork the repository
2. Create a feature branch: `git checkout -b feature/AmazingFeature`
3. Commit changes: `git commit -m 'Add AmazingFeature'`
4. Push to branch: `git push origin feature/AmazingFeature`
5. Open a Pull Request

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👤 Author

**Your Name**
- Website: [yourwebsite.com](https://yourwebsite.com)
- GitHub: [@yourusername](https://github.com/yourusername)
- LinkedIn: [Your LinkedIn](https://linkedin.com/in/yourusername)
- Email: your@email.com

## 🙏 Acknowledgments

- TinyMCE for the rich text editor
- Chart.js for analytics visualization
- Icons from [Your Icon Source]
- Inspiration from various portfolio designs

## 📞 Support

For issues, questions, or suggestions:
- Open an issue on GitHub
- Email: support@yourwebsite.com
- Documentation: [Wiki](https://github.com/yourusername/portfolio/wiki)

## 🗺️ Roadmap

- [ ] Email notifications
- [ ] Contact form with spam protection
- [ ] Image optimization
- [ ] Multi-language support
- [ ] API for mobile app
- [ ] Dark mode toggle
- [ ] Social media integration
- [ ] Newsletter subscription
- [ ] Comment system for blog
- [ ] Advanced search filters

---

**⭐ If you found this project helpful, please give it a star!**

Made with ❤️ by Ruhban Abdullah
