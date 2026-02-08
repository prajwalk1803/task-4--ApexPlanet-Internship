<?php
require_once("../config/db.php");
require_once("../config/helpers.php");
if(!isLoggedIn()) redirectTo("login.php");
if(isAdmin()) redirectTo("admin_dashboard.php");

if(!isset($_SESSION["cart"])) $_SESSION["cart"]=[];

if(isset($_GET["add"])){
  $pid=(int)$_GET["add"];
  if(!isset($_SESSION["cart"][$pid])) $_SESSION["cart"][$pid]=1;
  else $_SESSION["cart"][$pid]+=1;
  redirectTo("cart.php");
}

if(isset($_GET["remove"])){
  $pid=(int)$_GET["remove"];
  unset($_SESSION["cart"][$pid]);
  redirectTo("cart.php");
}

if(isset($_POST["checkout"])){
  $uid=$_SESSION["user_id"];
  $total=0;

  foreach($_SESSION["cart"] as $pid=>$qty){
    $item=$conn->query("SELECT price FROM menu_items WHERE id=$pid")->fetch_assoc();
    $total += $item["price"]*$qty;
  }

  $conn->query("INSERT INTO orders(user_id,total,status) VALUES($uid,$total,'pending')");
  $order_id=$conn->insert_id;

  foreach($_SESSION["cart"] as $pid=>$qty){
    $item=$conn->query("SELECT price FROM menu_items WHERE id=$pid")->fetch_assoc();
    $price=$item["price"];
    $conn->query("INSERT INTO order_items(order_id,item_id,qty,price) VALUES($order_id,$pid,$qty,$price)");
  }

  $_SESSION["cart"]=[];
  $msg="Order placed successfully!";
}
?>
<!DOCTYPE html>
<html><head>
<meta charset="UTF-8">
<title>Cart</title>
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
<h2 class="fw-bold mb-3">Cart</h2>
<?php if(isset($msg)): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>

<div class="card-glass p-3 shadow">
<table class="table table-hover">
<thead><tr><th>Dish</th><th>Qty</th><th>Price</th><th>Total</th><th></th></tr></thead>
<tbody>
<?php
$grand=0;
foreach($_SESSION["cart"] as $pid=>$qty):
  $p=$conn->query("SELECT * FROM menu_items WHERE id=$pid")->fetch_assoc();
  $t=$p["price"]*$qty;
  $grand+=$t;
?>
<tr>
<td class="fw-bold"><?php echo $p["name"]; ?></td>
<td><?php echo $qty; ?></td>
<td>₹<?php echo $p["price"]; ?></td>
<td>₹<?php echo $t; ?></td>
<td><a href="?remove=<?php echo $pid; ?>" class="btn btn-danger btn-sm">Remove</a></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<h4 class="fw-bold mt-3">Grand Total: ₹<?php echo $grand; ?></h4>

<form method="POST">
<button name="checkout" class="btn btn-warning mt-2">Checkout</button>
</form>
</div>
</div>
</body></html>
