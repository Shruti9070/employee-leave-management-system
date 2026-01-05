# Installation & Setup Guide

## Employee Leave Management System

Complete step-by-step installation and setup guide.

## Prerequisites

Before installing the system, ensure you have:

1. **Web Server**: Apache 2.4+ with mod_rewrite enabled
2. **PHP**: 7.4 or higher
3. **MySQL**: 5.7 or higher
4. **Browser**: Modern browser (Chrome, Firefox, Safari, Edge)

### Verify Prerequisites

```bash
# Check PHP version
php -v

# Check MySQL version
mysql --version

# Check Apache modules
apache2ctl -M | grep rewrite
```

## Step 1: Download & Extract Files

1. Download the project files
2. Extract to your web root (typically `C:\xampp\htdocs` on Windows)
3. Navigate to the directory:

```bash
cd d:\xampp\htdocs\employee_leave_management_system_STRUCTURE
```

## Step 2: Database Setup

### Create Database

```bash
# Open MySQL console
mysql -u root -p

# Create database
CREATE DATABASE employee_leave_management_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# Use the database
USE employee_leave_management_system;

# Import schema
SOURCE database/schema.sql;

# Exit
EXIT;
```

**Or via Command Line:**

```bash
mysql -u root -p < database/schema.sql
```

**Or via phpMyAdmin:**

1. Open phpMyAdmin
2. Click "New" to create database
3. Name it "employee_leave_management_system"
4. Click "Create"
5. Import `database/schema.sql` via "Import" tab

## Step 3: Configure Application

Edit `config/database.php`:

```php
<?php
// Database Configuration
define('DB_HOST', 'localhost');      // MySQL host
define('DB_USER', 'root');           // MySQL user
define('DB_PASS', '');               // MySQL password
define('DB_NAME', 'employee_leave_management_system');

// Application URL
define('APP_URL', 'http://localhost/employee_leave_management_system_STRUCTURE');

// Email Configuration
define('MAIL_FROM_EMAIL', 'noreply@elms.local');
define('MAIL_FROM_NAME', 'Employee Leave Management System');

// Other settings...
```

## Step 4: Web Server Configuration

### Apache Configuration

Ensure `.htaccess` is enabled:

```apache
<Directory "/path/to/public">
    AllowOverride All
    Require all granted
</Directory>
```

The project includes `.htaccess` in the `public/` directory. If it doesn't work:

1. Enable mod_rewrite:
   ```bash
   a2enmod rewrite
   sudo systemctl restart apache2
   ```

2. Update Apache configuration in `httpd.conf` or your virtual host:
   ```apache
   <VirtualHost *:80>
       ServerName localhost
       DocumentRoot "d:/xampp/htdocs/employee_leave_management_system_STRUCTURE/public"
       
       <Directory "d:/xampp/htdocs/employee_leave_management_system_STRUCTURE/public">
           AllowOverride All
           Order allow,deny
           Allow from all
           RewriteEngine On
           RewriteBase /employee_leave_management_system_STRUCTURE/public/
           RewriteCond %{REQUEST_FILENAME} !-f
           RewriteCond %{REQUEST_FILENAME} !-d
           RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
       </Directory>
   </VirtualHost>
   ```

### Nginx Configuration

Add to your Nginx server block:

```nginx
server {
    listen 80;
    server_name localhost;
    root /path/to/public;
    
    index index.php;
    
    location / {
        try_files $uri $uri/ /index.php?url=$request_uri;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
}
```

## Step 5: Set File Permissions

### Linux/Mac

```bash
# Change to project directory
cd /path/to/employee_leave_management_system_STRUCTURE

# Set permissions
chmod -R 755 .
chmod -R 755 public/
chmod -R 755 app/
chmod -R 755 views/

# If database directory exists, make it writable
chmod -R 777 storage/logs/
```

### Windows

1. Right-click folder → Properties
2. Security tab → Edit
3. Select user → Full Control → Apply

## Step 6: Verify Installation

### Check Directory Structure

```
employee_leave_management_system_STRUCTURE/
├── app/
│   ├── controllers/
│   ├── models/
│   ├── core/
│   └── views/
├── config/
│   └── database.php
├── database/
│   └── schema.sql
├── public/
│   ├── index.php
│   ├── .htaccess
│   └── assets/
├── views/
└── README.md
```

### Test Database Connection

Create a test file `test_db.php` in public directory:

```php
<?php
require_once dirname(__DIR__) . '/config/database.php';

try {
    $db = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($db->connect_error) {
        die('Connection failed: ' . $db->connect_error);
    }
    echo "Database connection successful!";
    $db->close();
} catch (Exception $e) {
    die('Error: ' . $e->getMessage());
}
?>
```

Access: `http://localhost/employee_leave_management_system_STRUCTURE/test_db.php`

## Step 7: Access the Application

### Initial Login

Open your browser and go to:

```
http://localhost/employee_leave_management_system_STRUCTURE
```

**Default Admin Credentials:**
- Email: `admin@elms.local`
- Password: `admin123`

## First Time Setup

### 1. Change Admin Password

1. Login with default credentials
2. Go to **Profile** → **Change Password**
3. Enter new secure password

### 2. Configure Leave Types

1. Go to **Admin** → **Leave Types**
2. Verify default leave types
3. Create custom leave types as needed

### 3. Add Employees

1. Go to **Admin** → **Users**
2. Click **Add User**
3. Enter employee details
4. System generates temporary password
5. Share credentials with employee

### 4. Set Manager Relationships

Edit each employee's profile and assign manager

### 5. Configure Holidays

1. Go to **Admin** → **Settings**
2. Add company holidays

## Troubleshooting

### Issue: "Page Not Found" (404)

**Solution:**
1. Verify mod_rewrite is enabled
2. Check .htaccess exists and is readable
3. Verify APP_URL in config matches your URL
4. Restart Apache/Nginx

### Issue: Database Connection Error

**Solution:**
1. Verify database credentials in config
2. Check MySQL is running
3. Verify database exists: `SHOW DATABASES;`
4. Check user has access: `SHOW GRANTS;`

### Issue: Permission Denied

**Solution:**
1. Check folder permissions: `ls -la`
2. Make directories writable: `chmod 755`
3. Check web server user ownership

### Issue: Blank Page / White Screen

**Solution:**
1. Check PHP error logs
2. Enable display errors in config
3. Check database connection
4. Verify all required files exist

### Issue: Session Issues

**Solution:**
1. Check PHP session settings
2. Verify session directory is writable
3. Clear browser cookies
4. Restart browser

### Issue: Email Not Sending

**Solution:**
1. Configure MAIL settings in config
2. Setup email server credentials
3. Check firewall/port 587 or 465
4. Verify sender email address

## Security Configuration

### Important Security Settings

1. **Database Credentials**
   - Change DB_PASS in config
   - Never commit credentials to git

2. **Application URL**
   - Update APP_URL for production
   - Use HTTPS in production

3. **Session Security**
   - Change SESSION_TIMEOUT if needed
   - Secure cookies in production

4. **File Permissions**
   - Don't make sensitive files world-readable
   - Restrict access to config directory

5. **Admin Account**
   - Change default password immediately
   - Create strong passwords (16+ characters)

## Performance Optimization

### Database

```sql
-- Add indexes for better performance
CREATE INDEX idx_user_email ON users(email);
CREATE INDEX idx_leave_user ON leaves(user_id);
CREATE INDEX idx_leave_dates ON leaves(start_date, end_date);
```

### PHP

Update `php.ini`:

```ini
max_execution_time = 30
memory_limit = 256M
upload_max_filesize = 10M
post_max_size = 10M
```

### Caching

Implement caching for frequently accessed data:
- User roles
- Leave types
- Holidays

## Backup Strategy

### Automated Database Backup

```bash
#!/bin/bash
# backup.sh
DATE=$(date +%Y%m%d_%H%M%S)
mysqldump -u root -p employee_leave_management_system > backup_$DATE.sql
```

### Daily Backups

Add to crontab:

```bash
0 2 * * * /path/to/backup.sh
```

## Monitoring & Maintenance

### Regular Tasks

1. **Daily**
   - Check error logs
   - Verify system availability

2. **Weekly**
   - Review audit logs
   - Check database size

3. **Monthly**
   - Update leave balances
   - Review pending requests

4. **Quarterly**
   - Security audit
   - Performance review

## Support & Documentation

For additional help:
- Check README.md
- Review application logs
- Contact system administrator

---

**Installation completed successfully!** 🎉

You can now access the system at:
`http://localhost/employee_leave_management_system_STRUCTURE`
