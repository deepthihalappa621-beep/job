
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

define('BASE_URL', 'http://localhost:8080/');

// ---------------------------------------------------------
// Database Configuration (Docker MySQL)
// ---------------------------------------------------------

define('DB_HOST', 'db:3306');
define('DB_NAME', 'student_registration_db');
define('DB_USER', 'root');
define('DB_PASS', 'root123');
define('DB_CHARSET', 'utf8mb4');

// ---------------------------------------------------------
// Privacy Configuration
// ---------------------------------------------------------

/**
 * false = Display complete contact details.
 * true  = Mask sensitive contact details.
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
// Helper Function: Escape HTML Output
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

        // Privacy masking disabled
        if (!PRIVACY_MASK_ENABLED) {
            return e($value);
        }

        // Mask email address
        if ($type === 'email') {
            $parts = explode('@', $value, 2);

            if (count($parts) === 2) {
                $username = $parts[0];
                $domain = $parts[1];

                $visible = substr($username, 0, 2);

                return e($visible . '****@' . $domain);
            }

            return e($value);
        }

        // Mask phone number
        if ($type === 'phone') {
            $length = strlen($value);

            if ($length <= 4) {
                return str_repeat('*', $length);
            }

            return e(
                substr($value, 0, 2) .
                str_repeat('*', max(0, $length - 4)) .
                substr($value, -2)
            );
        }

        // Hide residential address
        if ($type === 'address') {
            return '<span class="text-muted fst-italic">' .
                   '<i class="bi bi-shield-lock me-1"></i>' .
                   'Hidden for Privacy</span>';
        }

        return e($value);
    }
}

// ---------------------------------------------------------
// Timezone
// ---------------------------------------------------------

date_default_timezone_set('Asia/Kolkata');

// ---------------------------------------------------------
// Error Reporting (Local Development)
// ---------------------------------------------------------

error_reporting(E_ALL);
ini_set('display_errors', '1');
ini_set('log_errors', '1');

?>
