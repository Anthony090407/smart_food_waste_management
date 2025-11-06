<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "smartfooddb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Set charset
$conn->set_charset("utf8mb4");

// No closing PHP tag to avoid extra whitespace
