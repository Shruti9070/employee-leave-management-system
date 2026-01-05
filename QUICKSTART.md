# Quick Start Guide

## Employee Leave Management System

Get started in 5 minutes!

---

## Prerequisites Checklist

- [ ] PHP 7.4+ installed
- [ ] MySQL 5.7+ installed
- [ ] Apache/Nginx with mod_rewrite
- [ ] Files extracted to web root
- [ ] Database created

---

## 5-Minute Setup

### Step 1: Create Database (2 minutes)

Open MySQL and run:

```bash
# Option 1: Command line
mysql -u root < database/schema.sql

# Option 2: phpMyAdmin
1. Create new database: employee_leave_management_system
2. Import database/schema.sql file
3. Done!
```

### Step 2: Configure Application (1 minute)

Edit `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password');
define('DB_NAME', 'employee_leave_management_system');
define('APP_URL', 'http://localhost/employee_leave_management_system_STRUCTURE');
```

### Step 3: Restart Web Server (30 seconds)

```bash
# Apache
sudo systemctl restart apache2

# Or for Windows/XAMPP
Click "Restart" in XAMPP Control Panel
```

### Step 4: Access System (30 seconds)

Open browser:
```
http://localhost/employee_leave_management_system_STRUCTURE
```

Login with:
- **Email:** admin@elms.local
- **Password:** admin123

### Step 5: Change Admin Password (30 seconds)

1. Go to Profile → Change Password
2. Enter new password
3. Save

**Done! System is ready to use.** ✅

---

## Next Steps

### For Administrators

1. **Add Employees**
   - Admin → Users → Add User
   - Fill in employee details
   - System generates temp password

2. **Configure Leave Types** (Optional)
   - Admin → Leave Types
   - Review pre-configured types
   - Customize as needed

3. **Set Manager Relationships**
   - Edit employee → Assign manager
   - Manager can approve their team's leaves

### For Managers

1. **Review Pending Requests**
   - Left sidebar → Pending Approvals
   - Click on request
   - Add remarks (optional)
   - Approve or Reject

### For Employees

1. **Check Leave Balance**
   - Dashboard → See all balances
   - Shows available days per leave type

2. **Apply for Leave**
   - Click "Apply Leave"
   - Select type, dates, and reason
   - Submit request

3. **Track Status**
   - Leave History → Filter by status
   - Check approval status
   - View manager remarks

---

## Common Tasks

### How to Add a User?

1. Admin Dashboard
2. Click "Manage Users"
3. Click "Add User"
4. Fill form
5. Click "Create User"
6. Share credentials with employee

### How to Approve Leave?

1. Go to Leave Requests
2. Click on pending request
3. Add remarks (optional)
4. Click "Approve"
5. Employee notified

### How to View Reports?

1. Admin → Balance Reports
2. Select year
3. View organization-wide balances
4. Export if needed

### How to Change Password?

1. Profile Menu
2. "Change Password"
3. Enter old & new password
4. Save

---

## Login Information

### Admin Account
```
Email: admin@elms.local
Password: admin123 (CHANGE IMMEDIATELY!)
```

### Create Employee Account
```
1. Admin → Users → Add User
2. Fill details
3. Click "Create User"
4. Share temp password
5. Employee logs in and changes password
```

---

## Key Features at a Glance

| Feature | Admin | Manager | Employee |
|---------|-------|---------|----------|
| Dashboard | ✅ | ✅ | ✅ |
| Apply Leave | ❌ | ✅ | ✅ |
| View Balance | ✅ | ✅ | ✅ |
| Approve Leave | ✅ | ✅ | ❌ |
| Manage Users | ✅ | ❌ | ❌ |
| Leave Types | ✅ | ❌ | ❌ |
| Reports | ✅ | Limited | Limited |

---

## URL Quick Reference

```
Login Page
http://localhost/employee_leave_management_system_STRUCTURE

Employee Dashboard
http://localhost/employee_leave_management_system_STRUCTURE/employee/dashboard

Admin Dashboard
http://localhost/employee_leave_management_system_STRUCTURE/admin/dashboard

Apply Leave
http://localhost/employee_leave_management_system_STRUCTURE/employee/apply_leave

Leave Requests
http://localhost/employee_leave_management_system_STRUCTURE/leave/index

Manage Users
http://localhost/employee_leave_management_system_STRUCTURE/admin/users

Leave Types
http://localhost/employee_leave_management_system_STRUCTURE/admin/leave_types
```

---

## Help & Support

### If You Forget Password

1. Click "Forgot Password" on login page
2. Enter email
3. Check email for reset link
4. Create new password

### If You Get 404 Error

1. Check .htaccess in public folder
2. Verify APP_URL in config
3. Restart Apache
4. Clear browser cache

### If Database Won't Connect

1. Verify MySQL is running
2. Check credentials in config
3. Run schema.sql again
4. Check user has database access

### For More Help

- See `INSTALLATION.md` for detailed setup
- See `README.md` for complete documentation
- See `SYSTEM_SUMMARY.md` for technical details

---

## Important Settings

### Default Leave Types

- **Casual Leave**: 12 days/year
- **Sick Leave**: 10 days/year
- **Annual Leave**: 20 days/year
- **Unpaid Leave**: 30 days/year
- **Maternity Leave**: 90 days/year
- **Paternity Leave**: 15 days/year
- **Study Leave**: 10 days/year

### System Settings

- **Timezone**: Asia/Kolkata (edit in config)
- **Session Timeout**: 30 minutes
- **Working Days**: Mon-Fri (edit in config)
- **Weekends**: Sat-Sun (edit in config)

---

## Security Tips

1. ✅ **Change default admin password immediately**
2. ✅ **Use strong passwords** (16+ characters)
3. ✅ **Update database credentials** in config
4. ✅ **Backup database regularly**
5. ✅ **Review audit logs** periodically
6. ✅ **Disable debug mode** in production
7. ✅ **Use HTTPS** in production
8. ✅ **Limit access** to admin panel

---

## Troubleshooting Checklist

### Page Not Found?
- [ ] Check .htaccess exists
- [ ] Check APP_URL is correct
- [ ] Restart web server
- [ ] Clear browser cache

### Can't Login?
- [ ] Check email is correct
- [ ] Verify database connection
- [ ] Check user account exists
- [ ] Try admin@elms.local / admin123

### Leave won't submit?
- [ ] Check dates are valid
- [ ] Verify sufficient balance
- [ ] Check for date conflicts
- [ ] Validate all fields filled

### Reports not showing?
- [ ] Verify data exists
- [ ] Check selected year
- [ ] Try different filters
- [ ] Check database size

---

## Need Help?

**Documentation:**
- Quick Start: This file
- Setup Guide: INSTALLATION.md
- Full Docs: README.md
- Technical: SYSTEM_SUMMARY.md

**Contact Support:**
- Email: support@company.com
- Phone: +91-XXXX-XXXX-XXXX
- Chat: Internal support system

---

## What's Next?

After setup, consider:

1. **Train Users**
   - Conduct employee training
   - Share user guide
   - Set up help desk

2. **Customize**
   - Add company logo
   - Customize email templates
   - Setup additional holidays

3. **Integrate**
   - Connect with HR systems
   - Setup email notifications
   - Integrate with payroll

4. **Monitor**
   - Review daily reports
   - Check system logs
   - Verify backups

---

**System is ready for use!** 🎉

For detailed instructions, refer to `INSTALLATION.md`

For technical documentation, refer to `SYSTEM_SUMMARY.md`
