<?php
session_start();
require './../admin/config/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['user_id'])){
    header("Location: feed.php");
    exit();
}

$user_id = (int)$_GET['user_id'];

$user = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT full_name
FROM users
WHERE user_id='$user_id'
"));
?>

<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">

<title>Following</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">


</head>

<body>

<?php include './../includes/navbar.php'; ?>
<a
href="view_profile.php?user_id=<?php echo $user_id; ?>"
class="btn btn-secondary mb-4 mt-3">

← Back to Profile

</a>
<div class="container mt-5">

<h2 class="mb-4">

Following of <?php echo $user['full_name']; ?>

</h2>

<?php

$query=mysqli_query($conn,"
SELECT users.*
FROM followers
INNER JOIN users
ON followers.following_user_id = users.user_id
WHERE followers.follower_user_id = '$user_id'
");

if(mysqli_num_rows($query)>0){

while($row=mysqli_fetch_assoc($query)){

$check=mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM followers
WHERE follower_user_id='".$_SESSION['user_id']."'
AND following_user_id='".$row['user_id']."'
"));

?>

<div class="user-card d-flex align-items-center">

<img
src="../uploads/profile/<?php echo $row['profile_pic']; ?>"
class="profile">

<div class="ms-3 flex-grow-1">

<h5 class="mb-0">

<?php echo $row['full_name']; ?>

</h5>

<small>

@<?php echo $row['username']; ?>

</small>

</div>

<a
href="view_profile.php?user_id=<?php echo $row['user_id']; ?>"
class="btn btn-outline-dark me-2">

View Profile

</a>

<?php
if($_SESSION['user_id']!=$row['user_id']){
?>

<form
class="followForm">

<input
type="hidden"
name="following_user_id"
value="<?php echo $row['user_id']; ?>">

<button
class="btn btn-primary followBtn">

<?php
echo $check>0 ? "Following":"Follow";
?>

</button>

</form>

<?php
}
?>

</div>

<?php

}

}else{

echo "<div class='alert alert-info'>No followers found.</div>";

}

?>

</div>

<script>

document.querySelectorAll(".followForm").forEach(form=>{

form.addEventListener("submit",e=>{

e.preventDefault();

fetch("backend/follow_ajax.php",{

method:"POST",

body:new FormData(form)

})

.then(r=>r.json())

.then(data=>{

form.querySelector(".followBtn").innerHTML=data.text;

});

});

});

</script>

</body>
</html>