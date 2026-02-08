<?php
require_once("../config/db.php");
require_once("../config/helpers.php");
if(!isLoggedIn() || !isAdmin()) redirectTo("login.php");

if(isset($_GET["status"])){
  $id=(int)$_GET["id"];
  $st=sanitize($_GET["status"]);
  $conn->query("UPDATE orders SET status='$st' WHERE id=$id");
  redirectTo("manage_orders.php");
}

$res=$conn->query("SELECT orders.*, users.name FROM orders JOIN users ON orders.user_id=users.id ORDER BY orders.id DESC");
?>
<!DOCTYPE html>
<html><head>
<meta charset="UTF-8">
<title>Manage Orders</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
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
<h2 class="fw-bold mb-3">Manage Orders</h2>

<div class="card-glass p-3 shadow">
<table class="table table-hover align-middle">
<thead><tr><th>ID</th><th>User</th><th>Total</th><th>Status</th><th>Date</th><th>Update</th></tr></thead>
<tbody>
<?php while($o=$res->fetch_assoc()): ?>
<tr>
<td>#<?php echo $o["id"]; ?></td>
<td class="fw-bold"><?php echo $o["name"]; ?></td>
<td>₹<?php echo $o["total"]; ?></td>
<td><span class="badge bg-info"><?php echo $o["status"]; ?></span></td>
<td><?php echo $o["created_at"]; ?></td>
<td>
<a class="btn btn-sm btn-success" href="?id=<?php echo $o["id"]; ?>&status=delivered">Delivered</a>
<a class="btn btn-sm btn-warning" href="?id=<?php echo $o["id"]; ?>&status=out_for_delivery">Out</a>
<a class="btn btn-sm btn-primary" href="?id=<?php echo $o["id"]; ?>&status=preparing">Preparing</a>
<a class="btn btn-sm btn-danger" href="?id=<?php echo $o["id"]; ?>&status=cancelled">Cancel</a>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

</div>
</body></html>
