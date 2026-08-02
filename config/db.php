<?php
/*
 * Database connection.
 */

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$host = getenv('DB_HOST') ?: 'localhost';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';
$db_name = getenv('DB_NAME') ?: 'messmate_db';

try {
    $conn = new mysqli($host, $username, $password, $db_name);
    $conn->set_charset('utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('Database connection failed: ' . $e->getMessage());

    if (APP_ENV === 'development') {
        die('Database connection failed. Check config/db.php or your local database settings.');
    }

    http_response_code(500);
    die('Service temporarily unavailable.');
}
