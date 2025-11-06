<?php
session_start();
if (!isset($_SESSION['adminLoggedIn']) || $_SESSION['adminLoggedIn'] !== true) {
    header("Location: admin_login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | SmartWaste</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
body { font-family:'Inter',sans-serif; margin:0; padding:0; background:#f5f7fa; }
h2 { color:#1565c0; margin-bottom:15px; }

/* NAVBAR */
nav { background:#1565c0; color:#fff; padding:15px 30px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; }
nav .logo { font-size:1.5rem; font-weight:700; }
nav ul { display:flex; list-style:none; gap:20px; margin:0; padding:0; }
nav ul li a { color:#fff; text-decoration:none; font-weight:500; padding:8px 12px; border-radius:6px; transition:background 0.3s; }
nav ul li a:hover { background:rgba(255,255,255,0.2); }

/* CONTAINER */
.container { padding:30px; max-width:1200px; margin:auto; }

/* DASHBOARD CARDS */
.cards { display:flex; gap:20px; flex-wrap:wrap; margin-bottom:30px; }
.card { flex:1; min-width:220px; background:#fff; padding:20px; border-radius:12px; box-shadow:0 4px 20px rgba(0,0,0,0.05); text-align:center; }
.card h3 { margin-bottom:10px; color:#1565c0; }
.card p { font-size:1.5rem; font-weight:600; }

/* TABLES */
table { width:100%; border-collapse:collapse; background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 6px 20px rgba(0,0,0,0.08); margin-bottom:30px; }
th, td { padding:12px 15px; border-bottom:1px solid #eee; text-align:left; }
th { background:#1565c0; color:#fff; }
tr:hover { background:#f0f8ff; }
.delete-btn { background:#e53935; color:#fff; border:none; padding:5px 10px; border-radius:6px; cursor:pointer; transition:0.2s; }
.delete-btn:hover { background:#b71c1c; }

/* SECTION HEADINGS */
.section { margin-bottom:40px; }
.section h2 { margin-bottom:15px; }

/* RESPONSIVE */
@media(max-width:900px){ .cards { flex-direction:column; } nav ul { flex-direction:column; gap:10px; margin-top:10px; } }
</style>
</head>
<body>

<!-- NAVBAR -->
<nav>
  <div class="logo">🍽️ SmartWaste Admin</div>
  <ul>
    <li><a href="#dashboard">Dashboard</a></li>
    <li><a href="food_order.php">Orders</a></li>
    <li><a href="ngo_members.html">NGO Members</a></li>
    <li><a href="#" onclick="logout()">Logout</a></li>
  </ul>
</nav>


<div class="container">

  <!-- DASHBOARD CARDS -->
  <div id="dashboard" class="cards">
    <div class="card">
      <h3>Total Orders</h3>
      <p id="totalOrders">0</p>
    </div>
    <div class="card">
      <h3>Pending Orders</h3>
      <p id="pendingOrders">0</p>
    </div>
    <div class="card">
      <h3>Received Orders</h3>
      <p id="receivedOrders">0</p>
    </div>
  </div>

  <!-- ORDERS TABLE -->
  <div id="orders" class="section">
    <h2>All Food Orders</h2>
    <table id="orderTable">
      <thead>
        <tr>
          <th>Food Name</th>
          <th>Type</th>
          <th>Quantity</th>
          <th>Expiry</th>
          <th>Address</th>
          <th>Status</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>

</div>

<script>
// Redirect if not logged in
if(sessionStorage.getItem('adminLoggedIn') !== 'true'){ window.location.href = 'admin_login.html'; }

// Logout
function logout(){ sessionStorage.removeItem('adminLoggedIn'); window.location.href = 'admin_login.html'; }

// Load orders
function loadOrders(){
  fetch('get_food.php')
    .then(res => res.json())
    .then(data => {
      const tbody = document.querySelector('#orderTable tbody');
      tbody.innerHTML = '';
      let total = data.length;
      let pending = 0, received = 0;
      data.forEach(order => {
        if(order.status === 'pending') pending++;
        if(order.status === 'received') received++;

        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${order.foodName}</td>
          <td>${order.foodType}</td>
          <td>${order.quantity}</td>
          <td>${order.expiry}</td>
          <td>${order.address}</td>
          <td>${order.status}</td>
          <td><button class="delete-btn" onclick="deleteOrder(${order.id})">Delete</button></td>
        `;
        tbody.appendChild(tr);
      });

      document.getElementById('totalOrders').textContent = total;
      document.getElementById('pendingOrders').textContent = pending;
      document.getElementById('receivedOrders').textContent = received;
    });
}

// Delete order
function deleteOrder(id){
  if(confirm('Are you sure you want to delete this order?')){
    fetch('delete_order.php', {
      method:'POST',
      headers:{ 'Content-Type':'application/json' },
      body: JSON.stringify({id})
    })
    .then(res => res.text())
    .then(data => {
      if(data.trim() === 'success'){ loadOrders(); }
      else{ alert('Failed to delete order'); }
    });
  }
}

// Initial load
loadOrders();
</script>

</body>
</html>
