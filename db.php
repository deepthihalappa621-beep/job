
<?php
/**
 * =========================================================
 * JOB PORTAL
 * Database Connection
 * PHP PDO + MySQL
 * =========================================================
 */

// Load configuration
require_once __DIR__ . '/config.php';

try {

    // Read database settings
    $host = DB_HOST;
    $port = (string) DB_PORT;

    // Support host:port format if used
    if (strpos($host, ':') !== false) {
        $parts = explode(':', $host, 2);
        $host = $parts[0];
        $port = $parts[1];
    }

    // Validate port
    if (!ctype_digit($port) || (int)$port < 1 || (int)$port > 65535) {
        throw new RuntimeException('Invalid MySQL port configuration.');
    }

    // PDO connection string
    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=%s',
        $host,
        $port,
        DB_NAME,
        DB_CHARSET
    );

    // PDO options
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
        PDO::ATTR_PERSISTENT         => false,
    ];

    // Connect to MySQL
    $pdo = new PDO(
        $dsn,
        DB_USER,
        DB_PASS,
        $options
    );

} catch (Throwable $e) {

    // Log detailed error
    error_log('Job Portal Database Error: ' . $e->getMessage());

    http_response_code(500);

    // Safe error display for local development
    $errorMessage = htmlspecialchars(
        $e->getMessage(),
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );

    $safeDatabase = htmlspecialchars(
        DB_NAME,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );

    $safeHost = htmlspecialchars(
        DB_HOST,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );

    $safePort = htmlspecialchars(
        defined('DB_PORT') ? (string)DB_PORT : '3306',
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );

    die('
    <div style="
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
        <h2>Database Connection Failed</h2>

        <p>
            Unable to connect to
            <strong>' . $safeDatabase . '</strong>
            on
            <strong>' . $safeHost . ':' . $safePort . '</strong>.
        </p>

        <div style="
            background: white;
            padding: 12px;
            border: 1px solid #fed7d7;
            border-radius: 8px;
            overflow-wrap: anywhere;
        ">
            <strong>Details:</strong><br>
            ' . $errorMessage . '
        </div>

        <p>
            Check that MySQL is running and that the database
            and credentials are correct in config.php.
        </p>
    </div>
    ');
}
