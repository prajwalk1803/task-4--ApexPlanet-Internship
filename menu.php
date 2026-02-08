<?php
require_once("../config/db.php");
require_once("../config/helpers.php");
if(!isLoggedIn()) redirectTo("login.php");
if(isAdmin()) redirectTo("admin_dashboard.php");

$search = isset($_GET["search"]) ? sanitize($_GET["search"]) : "";
$category = isset($_GET["category"]) ? sanitize($_GET["category"]) : "";

$page = isset($_GET["page"]) ? (int)$_GET["page"] : 1;
if($page < 1) $page = 1;
$limit = 6;
$offset = ($page-1)*$limit;

$where=" WHERE available=1 ";
if($search!="") $where .= " AND name LIKE '%$search%' ";
if($category!="") $where .= " AND category='$category' ";

$totalRes=$conn->query("SELECT COUNT(*) as t FROM menu_items $where")->fetch_assoc();
$total=$totalRes["t"];
$pages=ceil($total/$limit);

$cats=$conn->query("SELECT DISTINCT category FROM menu_items");
$res=$conn->query("SELECT * FROM menu_items $where ORDER BY id DESC LIMIT $limit OFFSET $offset");
?>
<!DOCTYPE html>
<html><head>
<meta charset="UTF-8">
<title>Menu</title>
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
<h2 class="fw-bold mb-3">Menu</h2>

<div class="card-glass p-3 shadow mb-3">
<form class="row g-2">
  <div class="col-md-5">
    <input class="form-control" name="search" value="<?php echo $search; ?>" placeholder="Search dish...">
  </div>
  <div class="col-md-4">
    <select class="form-select" name="category">
      <option value="">All Categories</option>
      <?php while($c=$cats->fetch_assoc()): ?>
        <option value="<?php echo $c["category"]; ?>" <?php if($category==$c["category"]) echo "selected"; ?>>
          <?php echo $c["category"]; ?>
        </option>
      <?php endwhile; ?>
    </select>
  </div>
  <div class="col-md-3">
    <button class="btn btn-danger w-100">Apply</button>
  </div>
</form>
</div>

<div class="row g-3">
<?php while($m=$res->fetch_assoc()): ?>
  <div class="col-md-4">
    <div class="card-glass p-3 shadow">
      <h5 class="fw-bold"><?php echo $m["name"]; ?></h5>
      <p class="text-white-50"><?php echo $m["description"]; ?></p>
      <p class="fw-bold">₹<?php echo $m["price"]; ?></p>
      <a href="cart.php?add=<?php echo $m["id"]; ?>" class="btn btn-warning w-100">Add to Cart</a>
    </div>
  </div>
<?php endwhile; ?>
</div>

<nav class="mt-4">
<ul class="pagination">
<?php for($i=1;$i<=$pages;$i++): ?>
<li class="page-item <?php if($i==$page) echo "active"; ?>">
  <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo $search; ?>&category=<?php echo $category; ?>"><?php echo $i; ?></a>
</li>
<?php endfor; ?>
</ul>
</nav>

</div>
</body></html>
