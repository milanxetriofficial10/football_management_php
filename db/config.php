<?php
// Database configuration

$servername = "localhost"; // Usually localhost
$username = "root";        // Your MySQL username
$password = "Milan@1234";            // Your MySQL password
$database = "football_live_2026";    // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Optional: set charset to UTF-8
$conn->set_charset("utf8");
?>
