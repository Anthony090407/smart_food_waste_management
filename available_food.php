<?php
// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "smartfooddb";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch donations (all available rows)
$sql = "SELECT id, name, type, qty, expiry, location FROM donations ORDER BY expiry ASC";

$result = $conn->query($sql);

if(!$result){
    die("Query failed: " . $conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Available Food | SmartWaste</title>
<style>
  body { font-family: 'Inter', sans-serif; background:#f5f9ff; padding:20px; }
  h1 { color: #1565c0; text-align:center; margin-bottom:30px; }
  table { width:100%; border-collapse: collapse; background:#fff; box-shadow:0 4px 10px rgba(0,0,0,0.1); border-radius:10px; overflow:hidden; }
  th, td { padding:12px; text-align:left; border-bottom:1px solid #ddd; }
  th { background:#1565c0; color:#fff; }
  tr:hover { background:#e3f2fd; }
  .back-btn { display:inline-block; margin-bottom:20px; padding:10px 20px; background:#1565c0; color:#fff; border:none; border-radius:8px; cursor:pointer; }
  .back-btn:hover { background:#0d47a1; }
</style>
</head>
<body>

<h1>Available Food Donations</h1>

<button class="back-btn" onclick="window.location.href='index.html'">← Back to Home</button>

<?php if ($result->num_rows > 0): ?>
<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Food Name</th>
      <th>Type</th>
      <th>Quantity</th>
      <th>Expiry</th>
      <th>Location</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
      <td><?php echo $row['id']; ?></td>
      <td><?php echo $row['name']; ?></td>
      <td><?php echo $row['type']; ?></td>
      <td><?php echo $row['qty']; ?></td>
      <td><?php echo $row['expiry']; ?></td>
      <td>
        <a href="https://www.google.com/maps/search/?api=1&query=<?php echo urlencode($row['location']); ?>" target="_blank">
          <?php echo $row['location']; ?>
        </a>
      </td>
    </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<?php else: ?>
<p style="text-align:center;">No food donations available at the moment.</p>
<?php endif; ?>

</body>
</html>

<?php $conn->close(); ?>
