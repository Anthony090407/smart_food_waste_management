<?php
include 'db_connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | SmartWaste</title>
  <style>
    body {
      font-family: 'Inter', sans-serif;
      margin: 0;
      padding: 40px;
      background: #eef3f9;
    }
    h2 {
      color: #1565c0;
      margin-top: 40px;
      margin-bottom: 15px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
      margin-bottom: 40px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
      border-radius: 8px;
      overflow: hidden;
    }
    th, td {
      padding: 12px 15px;
      border: 1px solid #ddd;
      text-align: left;
    }
    th {
      background: #1565c0;
      color: white;
    }
    tr:nth-child(even) {
      background: #f9f9f9;
    }
  </style>
</head>
<body>
  <h1>📊 Admin Dashboard</h1>

  <!-- NGOs Section -->
  <h2>Registered NGOs</h2>
  <table>
    <tr>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM ngos");
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".htmlspecialchars($row['name'])."</td>
                    <td>".htmlspecialchars($row['email'])."</td>
                    <td>".htmlspecialchars($row['phone'])."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='3'>No NGOs registered yet.</td></tr>";
    }
    ?>
  </table>

  <!-- Donations Section -->
  <h2>Available Donations</h2>
  <table>
    <tr>
      <th>Food Item</th>
      <th>Quantity</th>
      <th>Type</th>
      <th>Expiry Date</th>
      <th>Location</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM donations WHERE qty > 0 ORDER BY created_at DESC");
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".htmlspecialchars($row['name'])."</td>
                    <td>".htmlspecialchars($row['qty'])."</td>
                    <td>".htmlspecialchars($row['type'])."</td>
                    <td>".htmlspecialchars($row['expiry'])."</td>
                    <td>".htmlspecialchars($row['location'])."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='5'>No donations available.</td></tr>";
    }
    ?>
  </table>

  <!-- Orders Section -->
  <h2>Orders Placed</h2>
  <table>
    <tr>
      <th>NGO Name</th>
      <th>Items</th>
      <th>Quantity</th>
      <th>Status</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>
                    <td>".htmlspecialchars($row['name'])."</td>
                    <td>".htmlspecialchars($row['items'])."</td>
                    <td>".htmlspecialchars($row['qty'])."</td>
                    <td>".htmlspecialchars($row['status'])."</td>
                  </tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No orders placed yet.</td></tr>";
    }
    ?>
  </table>

</body>
</html>
$result = $conn->query("SELECT * FROM ngos");
while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>".$row['name']."</td>
            <td>".$row['email']."</td>
            <td>".$row['phone']."</td>
          </tr>";
}
