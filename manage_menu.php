<?php
require_once("../config/db.php");
require_once("../config/helpers.php");
if(!isLoggedIn() || !isAdmin()) redirectTo("login.php");

if(isset($_POST["add"])){
  $name=sanitize($_POST["name"]);
  $desc=sanitize($_POST["description"]);
  $cat=sanitize($_POST["category"]);
  $price=(float)$_POST["price"];
  $conn->query("INSERT INTO menu_items(name,description,category,price,available) VALUES('$name','$desc','$cat',$price,1)");
  redirectTo("manage_menu.php");
}

if(isset($_GET["delete"])){
  $id=(int)$_GET["delete"];
  $conn->query("DELETE FROM menu_items WHERE id=$id");
  redirectTo("manage_menu.php");
}

$res=$conn->query("SELECT * FROM menu_items ORDER BY id DESC");
?>
<!DOCTYPE html>
<html><head>
<meta charset="UTF-8">
<title>Manage Menu</title>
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
<h2 class="fw-bold mb-3">Manage Menu Items</h2>

<div class="card-glass p-3 shadow mb-3">
<h5 class="fw-bold mb-2">Add Dish</h5>
<form method="POST" class="row g-2">
  <div class="col-md-3"><input class="form-control" name="name" placeholder="Dish Name" required></div>
  <div class="col-md-3"><input class="form-control" name="category" placeholder="Category" required></div>
  <div class="col-md-2"><input class="form-control" type="number" name="price" placeholder="Price" required></div>
  <div class="col-md-10"><input class="form-control" name="description" placeholder="Description"></div>
  <div class="col-md-2"><button class="btn btn-danger w-100" name="add">Add</button></div>
</form>
</div>

<div class="card-glass p-3 shadow">
<table class="table table-hover">
<thead><tr><th>ID</th><th>Name</th><th>Category</th><th>Price</th><th>Action</th></tr></thead>
<tbody>
<?php while($p=$res->fetch_assoc()): ?>
<tr>
<td><?php echo $p["id"]; ?></td>
<td class="fw-bold"><?php echo $p["name"]; ?></td>
<td><?php echo $p["category"]; ?></td>
<td>₹<?php echo $p["price"]; ?></td>
<td><a class="btn btn-danger btn-sm" href="?delete=<?php echo $p["id"]; ?>">Delete</a></td>
</tr>
<?php endwhile; ?>
</tbody>
</table>
</div>

</div>
</body></html>
