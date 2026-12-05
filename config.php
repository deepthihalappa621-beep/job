<?php
// Start session globally if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Application Metadata
define('SITE_NAME', 'Job Portal – Student Registration and Application System');
define('SITE_SHORT_NAME', 'CampusNaukri');
define('BASE_URL', 'http://localhost/job-portal/');

// Database Credentials (Update these for Cloud Deployment)
define('DB_HOST', '127.0.0.1:3307');
define('DB_NAME', 'student_registration_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

/**
 * PRIVACY CONFIGURATION OPTION
 * Set to false to display full phone, email, and residential address in the public directory (Academic Demo Mode).
 * Set to true to mask sensitive PII (Personal Identifiable Information) for production privacy compliance.
 */
define('PRIVACY_MASK_ENABLED', false);

// Allowed Departments List
$DEPARTMENTS = [
    'Computer Science and Engineering',
    'Artificial Intelligence and Machine Learning',
    'Information Science and Engineering',
    'Electronics and Communication Engineering',
    'Electrical and Electronics Engineering',
    'Civil Engineering',
    'Mechanical Engineering'
];

// Allowed Semesters List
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

/**
 * Helper function to safely escape HTML output
 */
function e($string) {
    return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
}

/**
 * Helper function to mask sensitive contact details when PRIVACY_MASK_ENABLED is true
 */
function formatSensitiveField($value, $type = 'text') {
    if (!PRIVACY_MASK_ENABLED) {
        return e($value);
    }
    if ($type === 'email') {
        $parts = explode('@', $value);
        if (count($parts) === 2) {
            return e(substr($parts[0], 0, 2) . '****@' . $parts[1]);
        }
    } elseif ($type === 'phone') {
        return e(substr($value, 0, 2) . '******' . substr($value, -2));
    } elseif ($type === 'address') {
        return '<span class="text-muted fst-italic"><i class="bi bi-shield-lock me-1"></i>Hidden for Privacy</span>';
    }
    return e($value);
}
