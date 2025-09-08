<?php
// dbconn.php — database connection file

// Show errors while debugging (remove in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_NAME = 'portfolio_db';  // change if your DB name is different
$DB_PASS = '';              // XAMPP default is empty password
$DB_PORT = '3307';              

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO(
        "mysql:host={$DB_HOST};port={$DB_PORT};dbname={$DB_NAME};charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        $options
    );
} catch (PDOException $e) {
    // Log error to Apache error log
    error_log('DB Connection Error: ' . $e->getMessage());
    // Show a safe message to the user
    die('Database connection failed. Please check your settings.');
}
