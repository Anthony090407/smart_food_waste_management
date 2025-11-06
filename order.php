<?php
include 'db_connect.php';

// Get POST data
$name    = $_POST['name'] ?? '';
$address = $_POST['address'] ?? '';
$contact = $_POST['contact'] ?? '';
$itemId  = $_POST['donation_id'] ?? '';
$qty     = (int)($_POST['qty'] ?? 0);

// Validation
if (!$name || !$address || !$contact || !$itemId || $qty <= 0) {
    die("All fields are required.");
}

// 1. Fetch donation details
$donation = $conn->query("SELECT * FROM donations WHERE id = $itemId AND qty >= $qty");
if (!$donation || $donation->num_rows == 0) {
    die("Not enough stock or item not found.");
}
$donationRow = $donation->fetch_assoc();
$itemName = $donationRow['name'];

// 2. Insert into orders
$stmt = $conn->prepare("INSERT INTO orders (name, address, contact, items, qty, status) VALUES (?, ?, ?, ?, ?, 'Pending')");
$stmt->bind_param("ssssi", $name, $address, $contact, $itemName, $qty);
$stmt->execute();

// 3. Reduce stock
$conn->query("UPDATE donations SET qty = qty - $qty WHERE id = $itemId");

echo "Order placed successfully!";
?>
