<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "smartfooddb";

// Connect to DB
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$email = $_POST['email'] ?? '';
$pass = $_POST['password'] ?? '';

if (!$email || !$pass) {
    echo "error";
    exit;
}

// Prepare query
$stmt = $conn->prepare("SELECT password FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo "error_email"; // Email not found
} else {
    $stmt->bind_result($hashedPassword);
    $stmt->fetch();

    // Correct way to check hashed password
    if (password_verify($pass, $hashedPassword)) {
        $_SESSION['user_email'] = $email;
        echo "success"; // Login successful
    } else {
        echo "error_password"; // Wrong password
    }
}

$stmt->close();
$conn->close();
?>
