<?php
/**
 * README - Employee Leave Management System
 */
?>

# Employee Leave Management System

A complete, industry-ready Employee Leave Management System built with Core PHP and MySQL.

## Features

### Employee Features
- **Leave Request Management**: Apply for various types of leave with reason and date selection
- **Leave Balance Tracking**: View real-time leave balance and usage
- **Request History**: Track all leave requests with status (pending, approved, rejected)
- **Profile Management**: Update personal and professional information
- **Password Management**: Secure password change functionality

### Manager Features
- **Request Approval**: Approve or reject employee leave requests
- **Team Monitoring**: View team members' leave history and balances
- **Decision Tracking**: Add remarks while approving/rejecting requests

### Administrator Features
- **User Management**: Create, edit, and manage employee accounts and roles
- **Leave Type Configuration**: Create and manage various leave types (CL, SL, PL, ML, etc.)
- **Leave Balance Management**: Initialize and manage leave balances for employees
- **Balance Reports**: Comprehensive reports on leave usage across organization
- **System Settings**: Configure leave policies and working days

## System Requirements

- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server with mod_rewrite enabled
- cURL extension enabled

## Installation

### 1. Database Setup

```bash
# Import the database schema
mysql -u root -p < database/schema.sql
```

### 2. Update Configuration

Edit `config/database.php` with your database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
define('DB_NAME', 'employee_leave_management_system');
define('APP_URL', 'http://localhost/employee_leave_management_system_STRUCTURE');
```

### 3. Web Server Configuration

#### Apache
Ensure `.htaccess` is present in the `public/` directory and mod_rewrite is enabled.

#### Nginx
Add the following to your Nginx configuration:

```nginx
location ~ \.php$ {
    fastcgi_pass unix:/var/run/php-fpm.sock;
    fastcgi_index index.php;
    fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
    include fastcgi_params;
}

location / {
    try_files $uri $uri/ /index.php?url=$request_uri;
}
```

### 4. File Permissions

```bash
chmod -R 755 public/
chmod -R 755 views/
chmod -R 755 app/
```

## Accessing the System

### Login Credentials

**Admin Account** (default):
- Email: admin@elms.local
- Password: admin123

**Note**: Change the default admin password immediately after first login.

### URLs

- **Login Page**: http://localhost/employee_leave_management_system_STRUCTURE/
- **Employee Dashboard**: http://localhost/employee_leave_management_system_STRUCTURE/employee/dashboard
- **Admin Dashboard**: http://localhost/employee_leave_management_system_STRUCTURE/admin/dashboard
- **Leave Requests**: http://localhost/employee_leave_management_system_STRUCTURE/leave/index

## Application Structure

```
├── app/
│   ├── controllers/          # Application controllers
│   ├── models/               # Data models
│   ├── core/                 # Core framework classes
│   └── views/                # View templates
├── config/                   # Configuration files
├── database/                 # Database schema and migrations
├── public/                   # Public accessible files
│   ├── index.php            # Entry point
│   └── assets/              # CSS, JS, images
└── views/                    # Template files
```

## Key Features Implementation

### Leave Request Workflow

1. **Employee applies for leave**
   - Select leave type
   - Choose date range
   - Provide reason
   - System validates availability

2. **Leave balance is deducted (pending)**
   - Days reserved but not deducted from used balance

3. **Manager/Admin reviews**
   - View request details
   - Can add remarks
   - Approve or reject

4. **Final status update**
   - If approved: balance updated
   - If rejected: balance released back to employee

### Leave Types

Predefined leave types:
- **Casual Leave (CL)**: 12 days/year
- **Sick Leave (SL)**: 10 days/year
- **Annual Leave (AL)**: 20 days/year
- **Unpaid Leave (UL)**: 30 days/year
- **Maternity Leave (ML)**: 90 days/year
- **Paternity Leave (PL)**: 15 days/year
- **Study Leave (STL)**: 10 days/year

### User Roles

1. **Admin**: Full system access
2. **Manager**: Can approve subordinate requests
3. **Employee**: Can apply and view own requests

## Security Features

- **CSRF Protection**: All forms have CSRF tokens
- **Password Hashing**: bcrypt password hashing
- **Session Management**: Secure session handling
- **Input Validation**: Server-side validation
- **SQL Injection Prevention**: Prepared statements
- **XSS Prevention**: HTML entity encoding
- **Authentication**: Login-required access control
- **Authorization**: Role-based access control

## Database Schema

### Users Table
- Employee information and authentication
- Role-based access control

### Leave Types Table
- Configurable leave types
- Paid/unpaid classification
- Approval requirements

### Leaves Table
- Individual leave requests
- Request status tracking
- Approval/rejection information

### Leave Balances Table
- Per-employee, per-leave-type balances
- Year-wise tracking
- Used/pending/available counts

### Holidays Table
- Configurable holidays
- Automatic working day calculation

### Audit Logs Table
- Track all system changes
- Security and compliance

## API Endpoints

### Authentication
- `POST /auth/login` - User login
- `POST /auth/register` - User registration
- `GET /auth/logout` - User logout
- `POST /auth/changePassword` - Change password

### Employee
- `GET /employee/dashboard` - Dashboard view
- `GET /employee/apply_leave` - Apply for leave
- `POST /employee/apply_leave` - Submit leave request
- `GET /employee/leave_history` - View leave history
- `GET /employee/profile` - View profile
- `POST /employee/updateProfile` - Update profile

### Leave Management
- `GET /leave/index` - View leave requests
- `GET /leave/view/{id}` - View request details
- `POST /leave/approve/{id}` - Approve request
- `POST /leave/reject/{id}` - Reject request

### Admin
- `GET /admin/dashboard` - Admin dashboard
- `GET /admin/users` - User management
- `GET /admin/leave_types` - Leave type management
- `GET /admin/balance_reports` - Balance reports

## Troubleshooting

### 404 Page Not Found
- Ensure mod_rewrite is enabled (Apache)
- Check .htaccess permissions
- Verify APP_URL in config

### Database Connection Error
- Check database credentials
- Ensure MySQL is running
- Verify database exists

### Session Issues
- Check PHP session.save_path
- Ensure write permissions on session directory
- Clear browser cookies if needed

### Password Reset
- Update the default admin password
- Use recovery email feature

## Maintenance

### Database Backup
```bash
mysqldump -u root -p employee_leave_management_system > backup.sql
```

### Regular Updates
- Review access logs
- Check audit logs for changes
- Update leave balances annually

## Support & Documentation

For support, bug reports, or feature requests, please contact the development team.

## License

Copyright © 2025 Employee Leave Management System. All rights reserved.

## Version

Version: 1.0.0
Last Updated: December 2025
