<?php
// Database configuration. Set DB_HOST, DB_USER, DB_PASS and DB_NAME in the
// hosting environment for production; local defaults are development-only.
$isProduction = strtolower(getenv('APP_ENV') ?: 'development') === 'production';

$host = getenv('DB_HOST') ?: ($isProduction ? '' : 'localhost');
$user = getenv('DB_USER') ?: ($isProduction ? '' : 'root');
$pass = getenv('DB_PASS') ?: '';
$dbname = getenv('DB_NAME') ?: ($isProduction ? '' : 'connecthub');

if ($isProduction && ($host === '' || $user === '' || $pass === '' || $dbname === '')) {
    error_log('ConnectHub database configuration is incomplete.');
    http_response_code(500);
    exit('Application configuration error.');
}

try {
    $conn = new mysqli($host, $user, $pass, $dbname);
    $conn->set_charset('utf8mb4');
} catch (Throwable $error) {
    // Keep connection details in server logs, never in the HTTP response.
    error_log('ConnectHub database connection failed: ' . $error->getMessage());
    http_response_code(500);
    exit($isProduction ? 'Service temporarily unavailable.' : 'Database connection failed. Check local configuration.');
}

require_once __DIR__ . '/security.php';
