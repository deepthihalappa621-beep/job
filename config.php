
<?php
/**
 * =========================================================
 * JOB PORTAL
 * Student Registration and Application Management System
 * Configuration File
 * =========================================================
 */

// Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Application Metadata
define('SITE_NAME', 'Job Portal – Student Registration and Application System');
define('SITE_SHORT_NAME', 'CampusNaukri');
define('BASE_URL', 'http://localhost/job-portal/');

// Database Configuration - XAMPP
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3307');
define('DB_NAME', 'student_registration_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Privacy Configuration
define('PRIVACY_MASK_ENABLED', true);

// Allowed Departments
$DEPARTMENTS = [
    'Computer Science and Engineering',
    'Artificial Intelligence and Machine Learning',
    'Information Science and Engineering',
    'Electronics and Communication Engineering',
    'Electrical and Electronics Engineering',
    'Civil Engineering',
    'Mechanical Engineering'
];

// Allowed Semesters
$SEMESTERS = [
    '1st Semester',
    '2nd Semester',
    '3rd Semester',
    '4th Semester',
    '5th Semester',
    '6th Semester',
    '7th Semester',
    '8th Semester'
];

// HTML Escape Helper
if (!function_exists('e')) {
    function e($string) {
        return htmlspecialchars(
            (string) $string,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    }
}

// Privacy Formatting Helper
if (!function_exists('formatSensitiveField')) {
    function formatSensitiveField($value, $type = 'text') {

        $value = (string) $value;

        if (!PRIVACY_MASK_ENABLED) {
            return e($value);
        }

        // Mask email
        if ($type === 'email') {
            $parts = explode('@', $value, 2);

            if (count($parts) === 2) {
                return e(
                    substr($parts[0], 0, 2) .
                    '****@' .
                    $parts[1]
                );
            }

            return e($value);
        }

        // Mask phone
        if ($type === 'phone') {
            $length = strlen($value);

            if ($length <= 4) {
                return str_repeat('*', $length);
            }

            return e(
                substr($value, 0, 2) .
                str_repeat('*', $length - 4) .
                substr($value, -2)
            );
        }

        // Hide address
        if ($type === 'address') {
            return '<span class="text-muted fst-italic">' .
                '<i class="bi bi-shield-lock me-1"></i>' .
                'Hidden for Privacy</span>';
        }

        return e($value);
    }
}

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Error Reporting - Development Only
error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('log_errors', '1');
