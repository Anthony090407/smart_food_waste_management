<?php
header('Content-Type: application/json');
$conn = new mysqli('localhost', 'root', '', 'smartfooddb');
if ($conn->connect_error) { die(json_encode([])); }

$sql = "SELECT id, name, email, phone FROM ngos ORDER BY id DESC";
$result = $conn->query($sql);
$ngos = [];
while($row = $result->fetch_assoc()){ $ngos[] = $row; }
echo json_encode($ngos);
$conn->close();
?>
