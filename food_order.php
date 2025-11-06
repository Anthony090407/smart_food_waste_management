<?php
// protect this page (optional)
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
<title>Food Orders | Admin</title>
<style>
body { font-family: Arial, sans-serif; background: #f5f7fa; margin:0; padding:0 20px; }
h2 { color: #1565c0; margin-top: 20px; text-align:center; }
.container { max-width:1200px; margin:20px auto; background:#fff; padding:20px; border-radius:8px; box-shadow:0 4px 8px rgba(0,0,0,0.1);}
.filters { margin-bottom:15px; text-align:center; }
.filters button { background:#e0e0e0; border:none; padding:8px 15px; margin:0 5px; border-radius:5px; cursor:pointer; font-weight:bold; transition:0.3s; }
.filters button.active, .filters button:hover { background:#1565c0; color:#fff; }
table { width:100%; border-collapse:collapse; margin-top:10px; }
th, td { padding:10px; border:1px solid #ddd; text-align:left; }
th { background:#1565c0; color:#fff; }
tr:nth-child(even) { background:#f9f9f9; }
tr:hover { background:#e3f2fd; }
button.delete-btn { background:#f44336; color:#fff; border:none; padding:5px 8px; border-radius:4px; cursor:pointer; transition:0.3s; }
button.delete-btn:hover { background:#d32f2f; }
button.mark-completed { background:#4caf50; color:#fff; border:none; padding:5px 8px; border-radius:4px; cursor:pointer; transition:0.3s; margin-left:5px; }
button.mark-completed:hover { background:#388e3c; }
.back-btn { display:inline-block; margin-bottom:15px; padding:8px 15px; background:#757575; color:#fff; border:none; border-radius:5px; text-decoration:none; font-weight:bold; transition:0.3s; }
.back-btn:hover { background:#424242; }
</style>
</head>
<body>

<!-- ✅ Back button now points to your dashboard -->
<a href="admin_dashboard.html" class="back-btn">← Back to Dashboard</a>

<div class="container">
  <h2>Food Orders</h2>

  <div class="filters">
    <button class="active" onclick="filterOrders('all')">All</button>
    <button onclick="filterOrders('pending')">Pending</button>
    <button onclick="filterOrders('received')">Received</button>
    <button onclick="filterOrders('completed')">Completed</button>
  </div>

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

<script>
let orders = [];

// Load data from donations table via get_food.php
function loadOrders() {
  fetch('get_food.php')
    .then(res => res.json())
    .then(data => { 
      orders = Array.isArray(data) ? data : [];
      renderOrders('all'); 
    })
    .catch(err => console.error("Error fetching orders:", err));
}

function renderOrders(statusFilter) {
  const tbody = document.querySelector('#orderTable tbody');
  tbody.innerHTML = '';
  orders.forEach(order => {
    if(statusFilter !== 'all' && order.status !== statusFilter) return;
    const tr = document.createElement('tr');
    tr.innerHTML = `
      <td>${order.foodName}</td>
      <td>${order.foodType}</td>
      <td>${order.quantity}</td>
      <td>${order.expiry}</td>
      <td>${order.address}</td>
      <td>${order.status}</td>
      <td>
        ${order.status !== 'completed' ? `
          <button class="delete-btn" onclick="deleteOrder(${order.id})">Delete</button>
          <button class="mark-completed" onclick="markCompleted(${order.id})">Completed</button>` 
        : ''}
      </td>
    `;
    tbody.appendChild(tr);
  });
}

function filterOrders(status) {
  document.querySelectorAll('.filters button').forEach(btn => btn.classList.remove('active'));
  document.querySelector(`.filters button[onclick="filterOrders('${status}')"]`).classList.add('active');
  renderOrders(status);
}

function deleteOrder(id) {
  if(!confirm('Are you sure you want to delete this order?')) return;
  fetch('delete_order.php', {
    method:'POST',
    headers:{ 'Content-Type':'application/json' },
    body: JSON.stringify({id})
  })
  .then(res=>res.text())
  .then(data=>{ 
    if(data.trim()==='success') loadOrders(); 
    else alert('Failed to delete'); 
  });
}

function markCompleted(id) {
  fetch('mark_completed.php', {
    method:'POST',
    headers:{ 'Content-Type':'application/json' },
    body: JSON.stringify({id})
  })
  .then(res=>res.text())
  .then(data=>{ 
    if(data.trim()==='success') loadOrders(); 
    else alert('Failed to update'); 
  });
}

// Initial load
loadOrders();
</script>

</body>
</html>
