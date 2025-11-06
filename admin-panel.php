<?php
$conn = new mysqli('localhost', 'root', '', 'smartfooddb');
if($conn->connect_error) die("DB Connection Failed");

$result = $conn->query("SELECT * FROM donations ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel | Donations</title>
<style>
table { border-collapse: collapse; width: 100%; }
th, td { border:1px solid #ccc; padding:8px; text-align:left; }
th { background:#1565c0; color:#fff; }
</style>
</head>
<body>
<h2>All Food Donations</h2>
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Quantity (kg)</th>
    <th>Type</th>
    <th>Expiry</th>
    <th>Location</th>
    <th>Added On</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['id'] ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= $row['qty'] ?></td>
    <td><?= $row['type'] ?></td>
    <td><?= $row['expiry'] ?></td>
    <td><?= htmlspecialchars($row['location']) ?></td>
    <td><?= $row['created_at'] ?></td>
</tr>
<?php endwhile; ?>
</table>
</body>
</html>
