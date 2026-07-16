<?php
session_start();
require './../admin/config/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn,"
SELECT *
FROM users
WHERE user_id='$user_id'
");

$user = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<title>Edit Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
<style>

body{

background:#f5f5f5;
transition:.3s;

}
.box{
    width:600px;
    margin:40px auto;
    background:white;
    padding:30px;
    border-radius:12px;
    box-shadow:0 0 10px rgba(0,0,0,.1);
}

img{
    width:120px;
    height:120px;
    border-radius:50%;
    object-fit:cover;
}

</style>

</head>

<body>
<?php include './../includes/navbar.php'; ?>
<div class="box">

<h3 class="mb-4">Edit Profile</h3>

<form
action="backend/update_profile.php"
method="POST"
enctype="multipart/form-data">

<div class="text-center mb-4">

<img src="../uploads/profile/<?php echo $user['profile_pic']; ?>">

</div>

<div class="mb-3">

<label>Full Name</label>

<input
type="text"
name="full_name"
class="form-control"
value="<?php echo $user['full_name']; ?>">

</div>

<div class="mb-3">

<label>Username</label>

<input
type="text"
name="username"
class="form-control"
value="<?php echo $user['username']; ?>">

</div>

<div class="mb-3">

<label>Bio</label>

<textarea
name="bio"
class="form-control"
rows="4"><?php echo $user['bio']; ?></textarea>

</div>

<div class="mb-3">

<label>Profile Picture</label>

<input
type="file"
name="profile_pic"
class="form-control">

</div>

<button
type="submit"
name="update"
class="btn btn-primary">

Update Profile

</button>

<a
href="profile.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>
<?php include './../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>