<?php
require_once("../config/db.php");
require_once("../config/helpers.php");

if($_SERVER["REQUEST_METHOD"]==="POST"){
  $email=sanitize($_POST["email"]);
  $pass=hash("sha256",$_POST["password"]);

  $stmt=$conn->prepare("SELECT * FROM users WHERE email=? AND password=? LIMIT 1");
  $stmt->bind_param("ss",$email,$pass);
  $stmt->execute();
  $res=$stmt->get_result();

  if($res->num_rows==1){
    $u=$res->fetch_assoc();
    $_SESSION["user_id"]=$u["id"];
    $_SESSION["name"]=$u["name"];
    $_SESSION["email"]=$u["email"];
    $_SESSION["role"]=$u["role"];

    if($u["role"]=="admin") redirectTo("admin_dashboard.php");
    redirectTo("user_dashboard.php");
  } else {
    $error="Invalid credentials!";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Login - FoodieHub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:linear-gradient(120deg,#b91c1c,#111827);min-height:100vh;}
.card{border-radius:20px;}
</style>
</head>
<body class="d-flex align-items-center justify-content-center">
<div class="container">
<div class="row justify-content-center">
<div class="col-md-5">
<div class="card shadow-lg p-4">
<h3 class="fw-bold text-center mb-3">🍽 FoodieHub Login</h3>
<?php if(isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<form method="POST">
<input class="form-control mb-3" name="email" placeholder="Email" required>
<input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
<button class="btn btn-danger w-100">Login</button>
</form>
<div class="text-center mt-3">
<a href="register.php">Create account</a> | <a href="forgot_password.php">Forgot password?</a>
</div>
</div>
</div>
</div>
</div>
</body>
</html>
