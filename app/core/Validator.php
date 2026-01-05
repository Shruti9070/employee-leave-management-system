<?php
/**
 * Validator Class
 * 
 * Input validation utilities
 */

class Validator {
    private static $errors = [];

    /**
     * Reset errors
     */
    public static function reset() {
        self::$errors = [];
    }

    /**
     * Get all errors
     */
    public static function getErrors() {
        return self::$errors;
    }

    /**
     * Remove error(s) for a field. If $contains provided, remove only messages containing it (case-insensitive).
     */
    public static function removeError($field, $contains = null) {
        if (!isset(self::$errors[$field])) return;
        if ($contains === null) {
            unset(self::$errors[$field]);
            return;
        }
        $filtered = [];
        foreach (self::$errors[$field] as $msg) {
            if (stripos($msg, $contains) === false) {
                $filtered[] = $msg;
            }
        }
        if (empty($filtered)) {
            unset(self::$errors[$field]);
        } else {
            self::$errors[$field] = $filtered;
        }
    }

    /**
     * Remove any error messages across all fields that contain the given text (case-insensitive).
     */
    public static function removeMessagesContaining($needle) {
        if (empty(self::$errors) || $needle === '' || $needle === null) return;
        foreach (array_keys(self::$errors) as $field) {
            self::removeError($field, $needle);
        }
    }

    /**
     * Check if there are errors
     */
    public static function hasErrors() {
        return count(self::$errors) > 0;
    }

    /**
     * Add error
     */
    public static function addError($field, $message) {
        if (!isset(self::$errors[$field])) {
            self::$errors[$field] = [];
        }
        self::$errors[$field][] = $message;
    }

    /**
     * Validate required field
     */
    public static function required($value, $field) {
        if (empty(trim($value))) {
            self::addError($field, ucfirst($field) . ' is required');
            return false;
        }
        return true;
    }

    /**
     * Validate email
     */
    public static function email($value, $field = 'Email') {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            self::addError($field, ucfirst($field) . ' is not valid');
            return false;
        }
        return true;
    }

    /**
     * Validate minimum length
     */
    public static function minLength($value, $length, $field) {
        if (strlen($value) < $length) {
            self::addError($field, ucfirst($field) . ' must be at least ' . $length . ' characters');
            return false;
        }
        return true;
    }

    /**
     * Validate maximum length
     */
    public static function maxLength($value, $length, $field) {
        if (strlen($value) > $length) {
            self::addError($field, ucfirst($field) . ' must not exceed ' . $length . ' characters');
            return false;
        }
        return true;
    }

    /**
     * Validate date format
     */
    public static function dateFormat($value, $format = 'Y-m-d', $field = 'Date') {
        $d = DateTime::createFromFormat($format, $value);
        if (!$d || $d->format($format) !== $value) {
            self::addError($field, ucfirst($field) . ' format is invalid');
            return false;
        }
        return true;
    }

    /**
     * Validate integer
     */
    public static function integer($value, $field) {
        if (!is_numeric($value) || intval($value) != $value) {
            self::addError($field, ucfirst($field) . ' must be an integer');
            return false;
        }
        return true;
    }

    /**
     * Validate date is not in past
     */
    public static function dateNotInPast($date, $field = 'Date') {
        if (strtotime($date) < strtotime(date('Y-m-d'))) {
            self::addError($field, ucfirst($field) . ' cannot be in the past');
            return false;
        }
        return true;
    }

    /**
     * Validate date range
     */
    public static function dateRange($startDate, $endDate, $field = 'Dates') {
        if (strtotime($startDate) > strtotime($endDate)) {
            self::addError($field, 'Start date must be before end date');
            return false;
        }
        return true;
    }

    /**
     * Validate match
     */
    public static function match($value1, $value2, $field) {
        if ($value1 !== $value2) {
            self::addError($field, ucfirst($field) . ' do not match');
            return false;
        }
        return true;
    }

    /**
     * Sanitize input
     */
    public static function sanitize($value) {
        return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Sanitize array
     */
    public static function sanitizeArray($data) {
        $sanitized = [];
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $sanitized[$key] = self::sanitizeArray($value);
            } else {
                $sanitized[$key] = self::sanitize($value);
            }
        }
        return $sanitized;
    }
}
