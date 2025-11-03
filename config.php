<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'u831363049_user11');
define('DB_PASS', '|Uf7Xy6MUP');
define('DB_NAME', 'u831363049_userLogin');

// Create database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>