<?php
/**
 * DATABASE CONFIGURATION
 * Database connection and PDO setup
 */

// Database credentials

define('DB_HOST', '127.0.0.1');  // IMPORTANT
define('DB_PORT', '5432');
define('DB_NAME', 'expense_tracker');
define('DB_USER', 'expense_user');
define('DB_PASS', 'PostgresStrong123');

try {
    $pdo = new PDO(
        "pgsql:host=127.0.0.1;port=5432;dbname=expense_tracker",
        'expense_user',
        'PostgresStrong123',
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    die("DB ERROR: " . $e->getMessage());
}


// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_httponly' => true,
        'cookie_samesite' => 'Strict',
        'use_strict_mode' => true
    ]);
}
?>