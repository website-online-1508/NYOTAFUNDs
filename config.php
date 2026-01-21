<?php
// config.php
// NYOTA FUND Project Configuration

// Swiftwallet API configuration
define('SWIFT_API_KEY', 'sw_ee948ede13582c351be28d0bc06925908f2e5f0ef7c10037b296fa54');
define('SWIFT_API_ENDPOINT', 'https://swiftwallet.co.ke/lipa');

// Database configuration (MySQL example)
define('DB_HOST', 'localhost');       // Hostname of your database server
define('DB_NAME', 'nyota_fund');     // Database name
define('DB_USER', 'root');            // Database username
define('DB_PASS', '');                // Database password

// Optional: timezone
date_default_timezone_set('Africa/Nairobi');

// Function to connect to database
function getDBConnection() {
    try {
        $dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4";
        $pdo = new PDO($dsn, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

// Optional: function to log messages for debugging
function logMessage($message) {
    file_put_contents('nyota_log.txt', date('Y-m-d H:i:s') . " - " . $message . PHP_EOL, FILE_APPEND);
}
?>