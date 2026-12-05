
<?php
/**
 * =========================================================
 * JOB PORTAL
 * Database Connection File
 * PHP PDO + MySQL
 * =========================================================
 */

// Load configuration
require_once __DIR__ . '/config.php';

// ---------------------------------------------------------
// Database Connection
// ---------------------------------------------------------

try {

    // Read database configuration
    $host = DB_HOST;
    $port = defined('DB_PORT') ? DB_PORT : '3306';

    // Support DB_HOST in host:port format
    if (strpos($host, ':') !== false) {
        $parts = explode(':', $host, 2);
        $host = $parts[0];
        $port = $parts[1];
    }

    // Convert localhost to IPv4 for non-default ports
    if (
        strtolower($host) === 'localhost' &&
        (string)$port !== '3306'
    ) {
        $host = '127.0.0.1';
    }

    // Build PDO connection string
    $dsn = "mysql:host={$host};port={$port};dbname=" .
           DB_NAME . ";charset=" . DB_CHARSET;

    // PDO options
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_PERSISTENT         => false,
    ];

    // Establish connection
    $pdo = new PDO(
        $dsn,
        DB_USER,
        DB_PASS,
        $options
    );

} catch (PDOException $e) {

    // Log actual database error
    error_log(
        'Job Portal Database Error: ' . $e->getMessage()
    );

    // Display friendly error message
    http_response_code(500);

    $displayHost = isset($host) ? $host : DB_HOST;
    $displayPort = isset($port) ? $port : '3306';

    die(
        '<div style="
            font-family: Arial, sans-serif;
            max-width: 650px;
            margin: 60px auto;
            padding: 30px;
            border-radius: 12px;
            background: #fff5f5;
            border: 1px solid #feb2b2;
            color: #9b2c2c;
            line-height: 1.6;
        ">
            <h2 style="margin-top:0;">
                Database Connection Failed
            </h2>

            <p>
                Unable to connect to
                <strong>' . htmlspecialchars(DB_NAME, ENT_QUOTES, 'UTF-8') . '</strong>
                on
                <strong>' . htmlspecialchars($displayHost, ENT_QUOTES, 'UTF-8') . ':' .
                htmlspecialchars((string)$displayPort, ENT_QUOTES, 'UTF-8') . '</strong>.
            </p>

            <p style="
                font-size: 14px;
                background: #ffffff;
                padding: 12px;
                border-radius: 8px;
                border: 1px solid #fed7d7;
                overflow-wrap: anywhere;
            ">
                <strong>Details:</strong><br>
                ' . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8') . '
            </p>

            <p>
                Please check whether MySQL is running and verify
                your database credentials in config.php.
            </p>
        </div>'
    );
}
