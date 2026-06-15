<?php
// Database connection settings
 $host = 'localhost';
 $dbname = 'food_order_db';
 $username = 'root';      // Default XAMPP/WAMP username
 $password = '';          // Default XAMPP/WAMP password (empty)

// Create PDO connection
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    // Set PDO error mode to exception
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Start session for cart
session_start();
?>