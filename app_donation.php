<?php
include 'db_connect.php';

$name     = $_POST['name'] ?? '';
$qty      = $_POST['qty'] ?? '';
$type     = $_POST['type'] ?? '';
$expiry   = $_POST['expiry'] ?? '';
$location = $_POST['location'] ?? '';

if (!$name || !$qty || !$type || !$expiry) {
    echo "Error: Missing required fields";
    exit;
}

$expirySQL = date('Y-m-d H:i:s', strtotime($expiry));

$stmt = $conn->prepare("INSERT INTO donations (name, qty, type, expiry, location) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) {
    echo "Error: " . $conn->error;
    exit;
}

$stmt->bind_param("sdsss", $name, $qty, $type, $expirySQL, $location);

if ($stmt->execute()) {
    echo "Inserted successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
