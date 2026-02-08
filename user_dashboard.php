<?php
require_once("../config/db.php");
require_once("../config/helpers.php");
if(!isLoggedIn()) redirectTo("login.php");
if(isAdmin()) redirectTo("admin_dashboard.php");

$uid=$_SESSION["user_id"];
$orders=$conn->query("SELECT COUNT(*) as c FROM orders WHERE user_id=$uid")->fetch_assoc();
$spent=$conn->query("SELECT IFNULL(SUM(total),0) as s FROM orders WHERE user_id=$uid")->fetch_assoc();
?>
<!DOCTYPE html>
<html><head>
<meta charset="UTF-8">
<title>User Dashboard</title>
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
<h2 class="fw-bold mb-2">Welcome, <?php echo $_SESSION["name"]; ?> 👋</h2>
<p class="text-white-50">Order delicious food in just few clicks!</p>

<div class="row g-3 mt-2">
  <div class="col-md-6"><div class="card-glass p-4 shadow">
    <h6 class="text-white-50">Total Orders</h6>
    <h1 class="fw-bold"><?php echo $orders["c"]; ?></h1>
  </div></div>

  <div class="col-md-6"><div class="card-glass p-4 shadow">
    <h6 class="text-white-50">Total Spent</h6>
    <h1 class="fw-bold">₹<?php echo $spent["s"]; ?></h1>
  </div></div>
</div>

<div class="mt-4">
  <a href="menu.php" class="btn btn-danger me-2">Browse Menu</a>
  <a href="cart.php" class="btn btn-warning me-2">Cart</a>
  <a href="my_orders.php" class="btn btn-primary">My Orders</a>
</div>
</div>
</body></html>
