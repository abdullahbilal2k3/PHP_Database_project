<?php
// Project configuration
$host = 'localhost';
$db   = 'book_system';
$user = 'root';
$pass = ''; 

// Error Reporting Settings (Requirement 7.3)
// Development mein 1 rakhein, Final submission par 0 kar dein
ini_set('display_errors', 0); 
ini_set('log_errors', 1);
ini_set('error_log', dirname(__FILE__) . '/../error_log.txt'); 
error_reporting(E_ALL);

try {
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];
    
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $pass, $options);

} catch (PDOException $e) {
    // Error ko file mein record karna
    error_log("Connection Error: " . $e->getMessage());
    
    // User ko generic message dikhana (Security)
    die("Database connection failed. Please try again later.");
}
?>