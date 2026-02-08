<?php
require_once("../config/db.php");
require_once("../config/helpers.php");

if($_SERVER["REQUEST_METHOD"]==="POST"){
  $name=sanitize($_POST["name"]);
  $email=sanitize($_POST["email"]);
  $pass=hash("sha256",$_POST["password"]);

  $stmt=$conn->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'user')");
  $stmt->bind_param("sss",$name,$email,$pass);

  if($stmt->execute()){
    redirectTo("login.php");
  } else {
    $error="Email already exists!";
  }
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Register - FoodieHub</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{background:linear-gradient(120deg,#dc2626,#111827);min-height:100vh;}
.card{border-radius:20px;}
</style>
</head>
<body class="d-flex align-items-center justify-content-center">
<div class="container">
<div class="row justify-content-center">
<div class="col-md-5">
<div class="card shadow-lg p-4">
<h3 class="fw-bold text-center mb-3">Create Account</h3>
<?php if(isset($error)): ?><div class="alert alert-danger"><?php echo $error; ?></div><?php endif; ?>
<form method="POST">
<input class="form-control mb-3" name="name" placeholder="Full Name" required>
<input class="form-control mb-3" name="email" placeholder="Email" required>
<input class="form-control mb-3" type="password" name="password" placeholder="Password" required>
<button class="btn btn-danger w-100">Register</button>
</form>
<div class="text-center mt-3"><a href="login.php">Back to Login</a></div>
</div>
</div>
</div>
</div>
</body>
</html>
