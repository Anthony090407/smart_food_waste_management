<?php
include 'db_connect.php'; // Connect to smartfooddb

if($_SERVER['REQUEST_METHOD'] !== 'POST'){
    echo 'error: invalid_method';
    exit;
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

if($name === '' || $email === '' || $password === ''){
    echo 'error: missing_fields';
    exit;
}

// Check if email already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->store_result();

if($stmt->num_rows > 0){
    echo 'error: email_exists';
    $stmt->close();
    $conn->close();
    exit;
}
$stmt->close();

// Insert new user
$hash = password_hash($password, PASSWORD_BCRYPT);
$stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $hash);

if($stmt->execute()){
    echo 'success';
} else {
    echo 'error: insert_failed';
}

$stmt->close();
$conn->close();
?>
