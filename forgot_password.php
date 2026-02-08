<?php
$msg="";
if($_SERVER["REQUEST_METHOD"]==="POST"){
  $msg="Demo Mode: Password reset link would be sent if email exists.";
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Forgot Password</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark text-white d-flex align-items-center justify-content-center vh-100">
<div class="card p-4 shadow-lg" style="border-radius:20px;width:420px;">
<h4 class="fw-bold text-center mb-3">Forgot Password</h4>
<?php if($msg!=""): ?><div class="alert alert-success"><?php echo $msg; ?></div><?php endif; ?>
<form method="POST">
<input class="form-control mb-3" name="email" placeholder="Enter email" required>
<button class="btn btn-danger w-100">Send Reset Link</button>
</form>
<div class="text-center mt-3"><a href="login.php">Back</a></div>
</div>
</body>
</html>
