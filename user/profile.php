

<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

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

// Total Posts
$post_query = mysqli_query($conn,"
SELECT COUNT(*) AS total_posts
FROM posts
WHERE user_id='$user_id'
");

$post = mysqli_fetch_assoc($post_query);

// Followers
$follower_query = mysqli_query($conn,"
SELECT COUNT(*) AS total_followers
FROM followers
WHERE following_user_id='$user_id'
");

$follower = mysqli_fetch_assoc($follower_query);

// Following
$following_query = mysqli_query($conn,"
SELECT COUNT(*) AS total_following
FROM followers
WHERE follower_user_id='$user_id'
");

$following = mysqli_fetch_assoc($following_query);


?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
<style>

body{

background:#f5f5f5;
transition:.3s;

}

.profile-card{
    width:650px;
    margin:50px auto;
    background:#fff;
    border-radius:15px;
    padding:30px;
    box-shadow:0 0 15px rgba(0,0,0,.1);
}

.profile-img{
    width:150px;
    height:150px;
    border-radius:50%;
    object-fit:cover;
    border:4px solid #0d6efd;
}

.info{
    margin-top:25px;
}

.info p{
    font-size:18px;
    margin-bottom:12px;
}

.bio{
    background:#f8f9fa;
    padding:15px;
    border-radius:10px;
}

</style>

</head>

<body>

<?php include './../includes/navbar.php'; ?>

<div class="profile-card text-center">

<img
src="../uploads/profile/<?php echo $user['profile_pic']; ?>"
class="profile-img">

<h3 class="mt-3">
<?php echo $user['full_name']; ?>
</h3>

<p class="text-muted">
@<?php echo $user['username']; ?>
</p>

<div class="row text-center mt-4 mb-4">

<div class="col">

<h5 class="mb-0">

<a
href="my_posts.php"
class="text-decoration-none text-dark">

<?php echo $post['total_posts']; ?>

</a>

</h5>

<small class="text-muted">
Posts
</small>

</div>

<div class="col">

<h5 class="mb-0">

<a
href="followers.php?user_id=<?php echo $user_id; ?>"
class="text-decoration-none text-dark">

<?php echo $follower['total_followers']; ?>

</a>

</h5>

<small class="text-muted">

Followers

</small>

</div>

<div class="col">

<h5 class="mb-0">

<a
href="following.php?user_id=<?php echo $user_id; ?>"
class="text-decoration-none text-dark">

<?php echo $following['total_following']; ?>

</a>

</h5>

<small class="text-muted">

Following

</small>

</div>

</div>

<div class="info text-start">

<p>
<strong>Email :</strong>
<?php echo $user['email']; ?>
</p>

<p>
<strong>Joined :</strong>
<?php echo date("d M Y",strtotime($user['created_at'])); ?>
</p>

<p>
<strong>Bio</strong>
</p>

<div class="bio">

<?php

if(empty($user['bio'])){

echo "No bio added.";

}else{

echo nl2br($user['bio']);

}

?>

</div>

</div>

<div class="mt-4">

<a
href="edit_profile.php"
class="btn btn-primary">

Edit Profile

</a>

<a
href="home.php"
class="btn btn-secondary">

Back

</a>

</div>

</div>
<?php include './../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>