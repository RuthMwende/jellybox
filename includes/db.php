<?php

// Database configuration
$host = "localhost";
$username = "root";
$password = "";
$database = "jellybox";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set character encoding (important for text data)
$conn->set_charset("utf8mb4");

?>