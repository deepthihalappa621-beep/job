
<?php
/**
 * =========================================================
 * JOB PORTAL
 * Student Registration and Application Management System
 * Configuration File
 * =========================================================
 */

// ---------------------------------------------------------
// Session Configuration
// ---------------------------------------------------------

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---------------------------------------------------------
// Application Metadata
// ---------------------------------------------------------

define('SITE_NAME', 'Job Portal – Student Registration and Application System');
define('SITE_SHORT_NAME', 'CampusNaukri');

define('BASE_URL', 'http://localhost/job-portal/');

// ---------------------------------------------------------
// Database Configuration - XAMPP
// ---------------------------------------------------------

define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3307');
define('DB_NAME', 'student_registration_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// ---------------------------------------------------------
// Privacy Configuration
// ---------------------------------------------------------

/**
 * true  = Mask email, phone and residential address.
 * false = Display complete contact information.
 */
define('PRIVACY_MASK_ENABLED', true);

// ---------------------------------------------------------
// Allowed Departments
// ---------------------------------------------------------

$DEPARTMENTS = [
    'Computer Science and Engineering',
    'Artificial Intelligence and Machine Learning',
    'Information Science and Engineering',
    'Electronics and Communication Engineering',
    'Electrical and Electronics Engineering',
    'Civil Engineering',
    'Mechanical Engineering'
];

// ---------------------------------------------------------
// Allowed Semesters
// ---------------------------------------------------------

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

// ---------------------------------------------------------
// Helper Function: Escape HTML
// ---------------------------------------------------------

if (!function_exists('e')) {
    function e($string) {
        return htmlspecialchars(
            (string) $string,
            ENT_QUOTES | ENT_SUBSTITUTE,
            'UTF-8'
        );
    }
}

// ---------------------------------------------------------
// Helper Function: Format Sensitive Information
// ---------------------------------------------------------

if (!function_exists('formatSensitiveField')) {

    function formatSensitiveField($value, $type = 'text') {

        $value = (string) $value;

        // If privacy masking is disabled
        if (!PRIVACY_MASK_ENABLED) {
            return e($value);
        }

        // Email masking
        if ($type === 'email') {

            $parts = explode('@', $value, 2);

            if (count($parts) === 2) {

                $username = $parts[0];
                $domain = $parts[1];

                return e(
                    substr($username, 0, 2) .
                    '****@' .
                    $domain
                );
            }

            return e($value);
        }

        // Phone number masking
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

        // Address privacy
        if ($type === 'address') {

            return '<span class="text-muted fst-italic">' .
                '<i class="bi bi-shield-lock me-1"></i>' .
                'Hidden for Privacy</span>';
        }

        // Default output
        return e($value);
    }
}

// ---------------------------------------------------------
// Timezone Configuration
// ---------------------------------------------------------

date_default_timezone_set('Asia/Kolkata');

// ---------------------------------------------------------
// Error Reporting - Development Mode
// ---------------------------------------------------------

error_reporting(E_ALL);

ini_set('display_errors', '1');
ini_set('log_errors', '1');

?>
