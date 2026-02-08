<?php
require_once("../config/db.php");
require_once("../config/helpers.php");
if(!isLoggedIn() || !isAdmin()) redirectTo("login.php");

if(isset($_GET["delete"])){
  $id=(int)$_GET["delete"];
  $conn->query("DELETE FROM users WHERE id=$id AND role!='admin'");
  redirectTo("manage_users.php");
}
$res=$conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html><head>
<meta charset="UTF-8">
<title>Manage Users</title>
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
<h2 class="fw-bold mb-3">Manage Users</h2>
<div class="card-glass p-3 shadow">
<table class="table table-hover">
<thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Date</th><th>Action</th></tr></thead>
<tbody>
<?php while($u=$res->fetch_assoc()): ?>
<tr>
<td><?php echo $u["id"]; ?></td>
<td class="fw-bold"><?php echo $u["name"]; ?></td>
<td><?php echo $u["email"]; ?></td>
<td><span class="badge bg-warning text-dark"><?php echo $u["role"]; ?></span></td>
<td><?php echo $u["created_at"]; ?></td>
<td>
<?php if($u["role"]!="admin"): ?>
<a class="btn btn-danger btn-sm" href="?delete=<?php echo $u["id"]; ?>">Delete</a>
<?php else: ?>
<span class="text-white-50">Protected</span>
<?php endif; ?>
</td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>
</div>
</body></html>
