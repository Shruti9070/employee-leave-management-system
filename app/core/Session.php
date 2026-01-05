<?php
/**
 * Session Handler Class
 * 
 * Manages user sessions
 */

class Session {
    
    public static function init() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    /**
     * Set session value
     */
    public static function set($key, $value) {
        $_SESSION[$key] = $value;
    }

    /**
     * Get session value
     */
    public static function get($key) {
        return $_SESSION[$key] ?? null;
    }

    /**
     * Check if session key exists
     */
    public static function exists($key) {
        return isset($_SESSION[$key]);
    }

    /**
     * Unset session value
     */
    public static function unset($key) {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
        }
    }

    /**
     * Destroy all sessions
     */
    public static function destroy() {
        $_SESSION = [];
        session_destroy();
    }

    /**
     * Flash message - single use message
     */
    public static function flash($key, $value = null) {
        if ($value === null) {
            $message = self::get($key);
            self::unset($key);
            return $message;
        } else {
            self::set($key, $value);
        }
    }

    /**
     * Check if user is logged in
     */
    public static function isLoggedIn() {
        return self::exists('user_id');
    }

    /**
     * Get logged in user ID
     */
    public static function getUserId() {
        return self::get('user_id');
    }

    /**
     * Get logged in user role
     */
    public static function getUserRole() {
        return self::get('user_role');
    }

    /**
     * Check user role
     */
    public static function hasRole($role) {
        $userRole = self::getUserRole();
        if (is_array($role)) {
            return in_array($userRole, $role);
        }
        return $userRole === $role;
    }
}
