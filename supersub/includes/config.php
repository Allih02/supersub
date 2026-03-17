<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'supersub_sys');
define('DB_PASS', 'supersub@001'); // Default XAMPP has no password
define('DB_NAME', 'supersub_db');

// Create connection
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

// Start session
session_start();

// Timezone setting
date_default_timezone_set('America/New_York');
?>