<?php
include 'db_connect.php';
header('Content-Type: application/json');

$sql = "SELECT id, name AS foodName, type AS foodType, qty AS quantity, expiry, address, status FROM donations ORDER BY id DESC";
$result = $conn->query($sql);

$donations = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $donations[] = $row;
    }
}

echo json_encode($donations);
$conn->close();
