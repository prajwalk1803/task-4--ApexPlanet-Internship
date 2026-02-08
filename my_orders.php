<?php
require_once("../config/db.php");
require_once("../config/helpers.php");
if(!isLoggedIn()) redirectTo("login.php");
if(isAdmin()) redirectTo("admin_dashboard.php");

$uid=$_SESSION["user_id"];
$res=$conn->query("SELECT * FROM orders WHERE user_id=$uid ORDER BY id DESC");
?>
<!DOCTYPE html>
<html><head>
<meta charset="UTF-8">
<title>My Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
</head><body>

<div class="sidebar">
  <h3 class="fw-bold text-white mb-4">🍽 FoodieHub</h3>
  <a href="user_dashboard.php">Dashboard</a>
  <a href="menu.php">Menu</a>
  <a href="cart.php">Cart</a>
  <a href="my_orders.php">My Orders</a>
  <a href="logout.php" class="bg-danger">Logout</a>
</div>

<div class="content">
<h2 class="fw-bold mb-3">My Orders</h2>
<div class="card-glass p-3 shadow">
<table class="table table-hover">
<thead><tr><th>Order ID</th><th>Total</th><th>Status</th><th>Date</th></tr></thead>
<tbody>
<?php while($o=$res->fetch_assoc()): ?>
<tr>
<td>#<?php echo $o["id"]; ?></td>
<td>₹<?php echo $o["total"]; ?></td>
<td><span class="badge bg-info"><?php echo $o["status"]; ?></span></td>
<td><?php echo $o["created_at"]; ?></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>
</body></html>
