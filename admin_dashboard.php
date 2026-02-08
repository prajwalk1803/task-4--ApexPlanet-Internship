<?php
require_once("../config/db.php");
require_once("../config/helpers.php");
if(!isLoggedIn() || !isAdmin()) redirectTo("login.php");

$users=$conn->query("SELECT COUNT(*) as c FROM users")->fetch_assoc();
$items=$conn->query("SELECT COUNT(*) as c FROM menu_items")->fetch_assoc();
$orders=$conn->query("SELECT COUNT(*) as c FROM orders")->fetch_assoc();
$revenue=$conn->query("SELECT IFNULL(SUM(total),0) as r FROM orders")->fetch_assoc();

$chart=$conn->query("SELECT DATE(created_at) as d, COUNT(*) as total FROM orders GROUP BY DATE(created_at) ORDER BY d DESC LIMIT 7");
$labels=[];$vals=[];
while($row=$chart->fetch_assoc()){ $labels[]=$row["d"]; $vals[]=$row["total"]; }
$labels=json_encode(array_reverse($labels));
$vals=json_encode(array_reverse($vals));
?>
<!DOCTYPE html>
<html><head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head><body>

<div class="sidebar">
  <h3 class="fw-bold text-white mb-4">👑 Admin Panel</h3>
  <a href="admin_dashboard.php">Dashboard</a>
  <a href="manage_users.php">Users</a>
  <a href="manage_menu.php">Menu Items</a>
  <a href="manage_orders.php">Orders</a>
  <a href="logout.php" class="bg-danger">Logout</a>
</div>

<div class="content">
<h2 class="fw-bold mb-3">Admin Dashboard</h2>
<p class="text-white-50">Restaurant Analytics Overview</p>

<div class="row g-3">
  <div class="col-md-3"><div class="card-glass p-3 shadow"><h6 class="text-white-50">Users</h6><h2 class="fw-bold"><?php echo $users["c"]; ?></h2></div></div>
  <div class="col-md-3"><div class="card-glass p-3 shadow"><h6 class="text-white-50">Menu Items</h6><h2 class="fw-bold"><?php echo $items["c"]; ?></h2></div></div>
  <div class="col-md-3"><div class="card-glass p-3 shadow"><h6 class="text-white-50">Orders</h6><h2 class="fw-bold"><?php echo $orders["c"]; ?></h2></div></div>
  <div class="col-md-3"><div class="card-glass p-3 shadow"><h6 class="text-white-50">Revenue</h6><h2 class="fw-bold">₹<?php echo $revenue["r"]; ?></h2></div></div>
</div>

<div class="card-glass p-4 shadow mt-4">
<h5 class="fw-bold">Orders Per Day</h5>
<canvas id="chart"></canvas>
</div>

<script>
new Chart(document.getElementById("chart"), {
  type:"line",
  data:{ labels: <?php echo $labels; ?>, datasets:[{label:"Orders", data:<?php echo $vals; ?>}] }
});
</script>

</div>
</body></html>
