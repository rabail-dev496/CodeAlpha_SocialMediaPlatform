

<?php
session_start();
require './../admin/config/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sign Up</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{

background:#f5f5f5;
transition:.3s;

}
.signup-box{
    width:420px;
    margin:60px auto;
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 0 15px rgba(0,0,0,.1);
}

.signup-box h2{
    text-align:center;
    margin-bottom:25px;
    font-weight:bold;
}

.btn-custom{
    width:100%;
}

.login-link{
    text-align:center;
    margin-top:15px;
}
</style>

</head>
<body>

<div class="signup-box">

<h2>Create Account</h2>

<form action="backend/signup_process.php" method="POST">

<div class="mb-3">
<label>Full Name</label>
<input type="text" name="full_name" class="form-control" required>
</div>

<div class="mb-3">

<label>Username</label>

<?php
if(isset($_SESSION['username_error'])){
?>
<div class="text-danger fw-bold mb-1">
    <?= $_SESSION['username_error']; ?>
</div>
<?php
unset($_SESSION['username_error']);
}
?>

<input
type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-3">

<label>Email</label>

<?php
if(isset($_SESSION['email_error'])){
?>
<div class="text-danger fw-bold mb-1">
    <?= $_SESSION['email_error']; ?>
</div>
<?php
unset($_SESSION['email_error']);
}
?>

<input
type="email"
name="email"
class="form-control"
required>

</div>

<!-- PASSWORD -->

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<!-- CONFIRM PASSWORD -->

<div class="mb-3">

<label>Confirm Password</label>

<?php
if(isset($_SESSION['password_error'])){
?>
<div class="text-danger fw-bold mb-1">
    <?= $_SESSION['password_error']; ?>
</div>
<?php
unset($_SESSION['password_error']);
}
?>

<input
type="password"
name="confirm_password"
class="form-control"
required>

</div>

<button
type="submit"
name="signup"
class="btn btn-primary btn-custom">

Sign Up

</button>

<div class="login-link">
Already have an account?
<a href="login.php">Login</a>
</div>

</form>

</div>
<?php include './../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>