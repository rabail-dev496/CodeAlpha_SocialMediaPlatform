<?php
session_start();

if(isset($_SESSION['user_id'])){
    header("Location: home.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{

background:#f5f5f5;
transition:.3s;

}

.login-box{
    width:400px;
    margin:80px auto;
    background:#fff;
    padding:30px;
    border-radius:12px;
    box-shadow:0 0 15px rgba(0,0,0,.1);
}

.login-box h2{
    text-align:center;
    margin-bottom:25px;
    font-weight:bold;
}

.btn-custom{
    width:100%;
}

.signup-link{
    text-align:center;
    margin-top:15px;
}

</style>

</head>

<body>

<div class="login-box">

<h2>Login</h2>



<form action="backend/login_process.php" method="POST">

<?php
if(isset($_SESSION['login_error'])){
?>
<div class="text-danger mb-2 fw-bold">
    <?php
    echo $_SESSION['login_error'];
    unset($_SESSION['login_error']);
    ?>
</div>
<?php
}
?>

<div class="mb-3">
<label>Email</label>
<input
type="email"
name="email"
class="form-control"
required>
</div>

<div class="mb-3">
<label>Password</label>
<input
type="password"
name="password"
class="form-control"
required>
</div>

<button
type="submit"
name="login"
class="btn btn-primary btn-custom">

Login

</button>

<div class="signup-link">

Don't have an account?

<a href="signup.php">

Sign Up

</a>

</div>

</form>

</div>
<?php include './../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>