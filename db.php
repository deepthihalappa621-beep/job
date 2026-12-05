<?php
require_once __DIR__ . '/config.php';

try {
    $host = DB_HOST;
    $port = defined('DB_PORT') ? DB_PORT : '3306';

    if (strpos($host, ':') !== false) {
        [$host, $port] = explode(':', $host, 2);
    }

    if (strtolower($host) === 'localhost' && (string)$port !== '3306') {
        $host = '127.0.0.1';
    }

    $dsn = "mysql:host={$host};port={$port};dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
} catch (PDOException $e) {
    error_log("Database Connection Error: " . $e->getMessage());
    die('
    <div style="font-family: sans-serif; max-width: 640px; margin: 60px auto; padding: 30px; border-radius: 12px; background: #fff5f5; border: 1px solid #feb2b2; color: #9b2c2c;">
        <h2 style="margin-top:0;">Database Connection Failed</h2>
        <p>Unable to connect to <strong>' . htmlspecialchars(DB_NAME) . '</strong> on <strong>' . htmlspecialchars(DB_HOST) . ':' . htmlspecialchars($port) . '</strong>.</p>
        <p style="font-size: 0.9rem; background: #fff; padding: 12px; border-radius: 8px; border: 1px solid #fed7d7;"><strong>Details:</strong> ' . htmlspecialchars($e->getMessage()) . '</p>
    </div>');
}