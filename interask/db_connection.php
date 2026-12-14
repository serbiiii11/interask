<?php
// db_connection.php - Database connection file

// Disable error reporting to prevent output
error_reporting(0);

// Database configuration
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sadproj";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection without outputting anything
if ($conn->connect_error) {
    // Don't output anything here - let the calling script handle it
    die(); // Silent failure - the calling script should check $conn->connect_error
}

// Optional: Set charset to utf8mb4 for full Unicode support
$conn->set_charset("utf8mb4");
?>