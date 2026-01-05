# Technical Analysis: Request/Response Formats & Leave Type Error

## 📡 REQUEST & RESPONSE FORMATS

### **Frontend to Backend Communication**

#### **1. Apply Leave Form (employee/apply_leave)**
**REQUEST FORMAT:**
- **Method:** POST
- **Content-Type:** application/x-www-form-urlencoded (HTML Form)
- **Data Sent:**
  ```
  POST /employee/apply_leave HTTP/1.1
  
  leave_type_id=1
  start_date=2025-12-30
  end_date=2025-12-31
  reason=Personal+Leave
  csrf_token=abc123xyz789
  ```

#### **2. AJAX Requests (JavaScript)**
**REQUEST FORMAT:**
- **Method:** Typically GET for data fetching
- **Content-Type:** application/x-www-form-urlencoded
- **Response:** Plain text or HTML

#### **3. Admin Dashboard (Admin Panel)**
**REQUEST FORMAT:**
- **Method:** GET (for view), POST (for create/update)
- **Data:** Form data with CSRF protection
- **Response:** HTML views with embedded data

---

## **DATABASE STRUCTURE (phpMyAdmin View)**

### **leave_types Table**
```
id              INT (Primary Key)
name            VARCHAR(100) - UNIQUE
code            VARCHAR(20) - UNIQUE
description     TEXT
color           VARCHAR(7) - Default: '#3498db'
days_per_year   INT - Default: 20
requires_approval BOOLEAN - Default: 1
is_paid         BOOLEAN - Default: 1
can_carry_forward BOOLEAN - Default: 0
max_carry_forward INT - Default: 0
status          ENUM('active', 'inactive') - Default: 'active'
created_at      TIMESTAMP
updated_at      TIMESTAMP
```

### **leave_balances Table**
```
user_id         INT - FOREIGN KEY (users.id)
leave_type_id   INT - FOREIGN KEY (leave_types.id)
balance_year    INT - Year of the balance
total_allocated INT - Days allocated
used            INT - Days used
pending         INT - Days pending approval
carried_forward INT - Days carried forward
```

---

## 🔴 "LEAVE TYPE NOT FOUND" ERROR - ROOT CAUSES & SOLUTIONS

### **Problem Locations:**
1. **AdminController.php (Line 269)** - When editing a leave type
2. **EmployeeController.php** - When applying for leave
3. **HTML Views** - When no leave types are loaded

---

### **CAUSE 1: Empty leave_types Table**
**Error:** No leave types in database
```php
// In EmployeeController.php - applyLeave()
$leaveTypes = $leaveTypeModel->getActiveTypes();
// Returns empty array []
```
**SYMPTOM:** Dropdown shows "No leave types available"

**SOLUTION:**
```sql
INSERT INTO leave_types (name, code, description, days_per_year, is_paid, requires_approval, can_carry_forward, max_carry_forward, color, status) VALUES
('Annual Leave', 'AL', 'Paid annual leave', 20, 1, 1, 0, 0, '#3498db', 'active'),
('Sick Leave', 'SL', 'Sick leave', 10, 1, 0, 0, 0, '#e74c3c', 'active'),
('Casual Leave', 'CL', 'Casual leave', 5, 1, 0, 0, 0, '#2ecc71', 'active');
```

---

### **CAUSE 2: No Leave Balance Records**
**Error:** Leave type exists but balance is missing
```php
// In EmployeeController.php
$balances = $balanceModel->getUserBalances($userId);
// Returns no data for that leave_type_id
```
**SYMPTOM:** Form loads but balance info shows 0

**SOLUTION:**
Call `initializeBalance()` which is already in the code:
```php
$balanceModel->initializeBalance($userId);
```

---

### **CAUSE 3: Inactive Leave Types**
**Error:** Leave type status is 'inactive' not 'active'
```sql
-- Query in LeaveType.php
SELECT * FROM leave_types WHERE status = 'active'
-- Returns empty if all types are inactive
```

**SOLUTION - Check in phpMyAdmin:**
```sql
UPDATE leave_types SET status = 'active' WHERE status = 'inactive';
```

---

### **CAUSE 4: Invalid leave_type_id in POST Request**
**Error:** Form submitted with invalid ID
```php
// In EmployeeController.php - Line 67
$ltId = isset($_POST['leave_type_id']) ? (int)$_POST['leave_type_id'] : 0;
$activeIds = array_map(fn($t) => (int)$t['id'], $leaveTypes ?? []);

if ($ltId <= 0 || !in_array($ltId, $activeIds, true)) {
    $ltId = $activeIds[0]; // Falls back to first type
}
```
**SYMPTOM:** Wrong type selected or zero sent

**FIX:** Validation happens, so should auto-correct

---

## ✅ COMPLETE DIAGNOSTIC CHECKLIST

### **Step 1: Check Database Connection**
```php
// Test in browser: http://localhost/employee_leave_management_system/public/test_connection.php
// Should show: "✓ Database Connected"
```

### **Step 2: Check Leave Types Exist**
```php
// Test in browser: http://localhost/employee_leave_management_system/public/test_leave_types.php
// Should show list of leave types
```

### **Step 3: Check Leave Balances**
```php
// Test in browser: http://localhost/employee_leave_management_system/public/diagnose_balances.php
// Should show balances for current user
```

### **Step 4: Verify phpMyAdmin**
```sql
-- In phpMyAdmin > employee_leave_management_system database:

-- Check leave types
SELECT * FROM leave_types;  -- Should show >= 1 row

-- Check user balances
SELECT * FROM leave_balances WHERE user_id = 1;

-- Check if types are active
SELECT * FROM leave_types WHERE status = 'active';
```

---

## 🔧 QUICK FIX STEPS

### **If You See "Leave Type Not Found":**

**Step 1:** Go to http://localhost/phpmyadmin/
- Database: `employee_leave_management_system`
- Table: `leave_types`

**Step 2:** Check if table has data
```sql
SELECT COUNT(*) FROM leave_types;
-- If result is 0, insert defaults above
```

**Step 3:** Check if types are ACTIVE
```sql
SELECT id, name, status FROM leave_types;
-- All should show 'active'
```

**Step 4:** Initialize balances for user
```sql
INSERT INTO leave_balances (user_id, leave_type_id, balance_year, total_allocated, used, pending)
SELECT u.id, lt.id, YEAR(NOW()), lt.days_per_year, 0, 0
FROM users u
CROSS JOIN leave_types lt
WHERE u.id = [YOUR_USER_ID]
AND NOT EXISTS (
    SELECT 1 FROM leave_balances
    WHERE user_id = u.id
    AND leave_type_id = lt.id
    AND balance_year = YEAR(NOW())
);
```

**Step 5:** Test the apply leave form again
- Go to Employee Dashboard → Apply Leave
- Dropdown should now show leave types

---

## 📊 REQUEST/RESPONSE FLOW

```
┌─────────────────────────────────────┐
│  Browser (Frontend)                 │
│  - HTML Form                        │
│  - JavaScript (script.js)           │
└──────────────┬──────────────────────┘
               │
               │ POST (Form Data)
               │ leave_type_id=1&start_date=2025-12-30
               │
               ▼
┌─────────────────────────────────────┐
│  PHP Backend (app/controllers/)     │
│  - EmployeeController               │
│  - Validates Input                  │
│  - Checks Leave Type Exists         │◄── ERROR HERE if type not found
│  - Creates Leave Record             │
└──────────────┬──────────────────────┘
               │
               │ Query Database
               │
               ▼
┌─────────────────────────────────────┐
│  MySQL Database                     │
│  - leave_types table                │
│  - leave_balances table             │
│  - leaves table                     │
└──────────────┬──────────────────────┘
               │
               │ Return Result
               │
               ▼
┌─────────────────────────────────────┐
│  Response to Browser                │
│  - Redirect to Dashboard (Success)  │
│  - Or Return Form with Errors       │
└─────────────────────────────────────┘
```

---

## 🎯 SUMMARY

| Item | Format |
|------|--------|
| **Form Submissions** | application/x-www-form-urlencoded |
| **CSRF Token** | Hidden input in form |
| **Database Driver** | PDO (MySQL) |
| **Response Type** | HTML/Redirect |
| **Error Format** | HTML error messages in form |

**Most Common Cause:** Missing leave types in `leave_types` table or balances not initialized.
