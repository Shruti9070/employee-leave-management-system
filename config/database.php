<?php
/**
 * Database Configuration
 * 
 * This file contains database connection settings
 */

// Database Configuration
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3307'); // XAMPP MySQL port (phpMyAdmin reports 3307)
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'employee_leave_management_system');


// Application Configuration
define('APP_NAME', 'Employee Leave Management System');
// Base URL (DocumentRoot is public folder, so no path needed)
define('APP_URL', 'http://localhost');
define('APP_VERSION', '1.0.0');

// Security Configuration
define('ENCRYPTION_KEY', 'your-secret-key-change-in-production');
define('SESSION_TIMEOUT', 1800); // 30 minutes

// Email Configuration (Optional - for notifications)
define('MAIL_FROM_EMAIL', 'noreply@elms.local');
define('MAIL_FROM_NAME', 'Employee Leave Management System');

// File Upload Configuration
define('UPLOAD_DIR', 'public/uploads/');
define('MAX_FILE_SIZE', 5242880); // 5MB
define('ALLOWED_EXTENSIONS', ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png']);

// Date Configuration
define('DATE_FORMAT', 'Y-m-d');
define('DATETIME_FORMAT', 'Y-m-d H:i:s');
define('DISPLAY_DATE_FORMAT', 'd-M-Y');

// Leave Configuration
define('WORKING_DAYS_PER_WEEK', 5); // Monday to Friday
define('WEEKEND_DAYS', [0, 6]); // Sunday and Saturday

// Pagination
define('ITEMS_PER_PAGE', 15);

// Error Reporting
error_reporting(E_ALL);
ini_set('display_errors', 1); // Enable during debugging; set to 0 in production
ini_set('log_errors', 1);
ini_set('error_log', dirname(__DIR__) . '/storage/logs/error.log');

// Timezone
date_default_timezone_set('Asia/Kolkata');
