<?php
/**
 * Authentication Class
 * 
 * Handles user authentication
 */

class Auth {
    private static $db;

    public function __construct() {
        self::$db = Database::getInstance();
    }

    /**
     * Register new user
     */
    public static function register($data) {
        self::$db = Database::getInstance();
        
        // Validate input
        Validator::reset();
        Validator::required($data['name'], 'Name');
        Validator::required($data['email'], 'Email');
        Validator::email($data['email'], 'Email');
        Validator::required($data['password'], 'Password');
        Validator::minLength($data['password'], 6, 'Password');
        Validator::required($data['employee_id'], 'Employee ID');

        if (Validator::hasErrors()) {
            return ['success' => false, 'errors' => Validator::getErrors()];
        }

        // Check if email exists
        $sql = "SELECT id FROM users WHERE email = ?";
        self::$db->query($sql);
        self::$db->bind('s', $data['email']);
        
        if (self::$db->single()) {
            return ['success' => false, 'errors' => ['email' => ['Email already exists']]];
        }

        // Check if employee_id exists
        $sql = "SELECT id FROM users WHERE employee_id = ?";
        self::$db->query($sql);
        self::$db->bind('s', $data['employee_id']);
        
        if (self::$db->single()) {
            return ['success' => false, 'errors' => ['employee_id' => ['Employee ID already exists']]];
        }

        // Hash password and insert user
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        
        $sql = "INSERT INTO users (name, email, password, employee_id, phone, department, position, role, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, 'employee', 'active')";
        
        if (self::$db->query($sql)) {
            self::$db->bind('s', $data['name']);
            self::$db->bind('s', $data['email']);
            self::$db->bind('s', $hashedPassword);
            self::$db->bind('s', $data['employee_id']);
            self::$db->bind('s', $data['phone'] ?? '');
            self::$db->bind('s', $data['department'] ?? '');
            self::$db->bind('s', $data['position'] ?? '');
            
            if (self::$db->execute()) {
                return ['success' => true, 'message' => 'Registration successful'];
            }
        }

        return ['success' => false, 'errors' => ['general' => ['Registration failed']]];
    }

    /**
     * Login user
     */
    public static function login($email, $password) {
        self::$db = Database::getInstance();
        
        // Validate input
        Validator::reset();
        Validator::required($email, 'Email');
        Validator::required($password, 'Password');

        if (Validator::hasErrors()) {
            return ['success' => false, 'errors' => Validator::getErrors()];
        }

        // Find user by email
        $sql = "SELECT id, name, email, password, role, status FROM users WHERE email = ?";
        self::$db->query($sql);
        self::$db->bind('s', $email);
        
        $user = self::$db->single();

        if (!$user) {
            return ['success' => false, 'errors' => ['general' => ['Invalid email or password']]];
        }

        // Check password
        if (!password_verify($password, $user['password'])) {
            return ['success' => false, 'errors' => ['general' => ['Invalid email or password']]];
        }

        // Check if user is active
        if ($user['status'] !== 'active') {
            return ['success' => false, 'errors' => ['general' => ['Your account is inactive']]];
        }

        // Set session
        Session::set('user_id', $user['id']);
        Session::set('user_name', $user['name']);
        Session::set('user_email', $user['email']);
        Session::set('user_role', $user['role']);
        
        return ['success' => true, 'message' => 'Login successful'];
    }

    /**
     * Logout user
     */
    public static function logout() {
        Session::destroy();
        return true;
    }

    /**
     * Change password
     */
    public static function changePassword($userId, $oldPassword, $newPassword, $confirmPassword) {
        self::$db = Database::getInstance();
        
        // Validate input
        Validator::reset();
        Validator::required($oldPassword, 'Old Password');
        Validator::required($newPassword, 'New Password');
        Validator::minLength($newPassword, 6, 'New Password');
        Validator::match($newPassword, $confirmPassword, 'Passwords');

        if (Validator::hasErrors()) {
            return ['success' => false, 'errors' => Validator::getErrors()];
        }

        // Get user
        $sql = "SELECT password FROM users WHERE id = ?";
        self::$db->query($sql);
        self::$db->bind('i', $userId);
        
        $user = self::$db->single();

        if (!$user) {
            return ['success' => false, 'errors' => ['general' => ['User not found']]];
        }

        // Check old password
        if (!password_verify($oldPassword, $user['password'])) {
            return ['success' => false, 'errors' => ['old_password' => ['Old password is incorrect']]];
        }

        // Update password
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $sql = "UPDATE users SET password = ? WHERE id = ?";
        
        if (self::$db->query($sql)) {
            self::$db->bind('s', $hashedPassword);
            self::$db->bind('i', $userId);
            
            if (self::$db->execute()) {
                return ['success' => true, 'message' => 'Password changed successfully'];
            }
        }

        return ['success' => false, 'errors' => ['general' => ['Failed to change password']]];
    }
}
