<?php
/**
 * CSRF Protection Class
 * 
 * Generates and validates CSRF tokens
 */

class CSRF {
    
    /**
     * Generate CSRF token
     */
    public static function generateToken() {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    /**
     * Get CSRF token
     */
    public static function getToken() {
        return self::generateToken();
    }

    /**
     * Validate CSRF token
     */
    public static function validateToken($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    /**
     * Output CSRF token as hidden input
     */
    public static function outputToken() {
        echo '<input type="hidden" name="csrf_token" value="' . self::getToken() . '">';
    }
}
