<?php
// Database connection
$servername = "localhost"; // usually localhost
$username   = "root";      // your DB username
$password   = "";          // your DB password
$dbname     = "smartfooddb";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ngoName  = $_POST['name']  ?? '';
    $ngoEmail = $_POST['email'] ?? '';
    $ngoPhone = $_POST['phone'] ?? '';

    if (!empty($ngoName) && !empty($ngoEmail) && !empty($ngoPhone)) {
        $stmt = $conn->prepare("INSERT INTO ngos (name, email, phone) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $ngoName, $ngoEmail, $ngoPhone);

        if ($stmt->execute()) {
            echo "success";
        } else {
            echo "error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo "error: missing fields";
    }
}

$conn->close();
?>
