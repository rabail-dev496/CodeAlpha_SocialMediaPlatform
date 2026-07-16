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

$user_query = mysqli_query($conn,"
SELECT *
FROM users
WHERE user_id='$user_id'
LIMIT 1
");

if(mysqli_num_rows($user_query)==0){
    header("Location: feed.php");
    exit();
}

$user = mysqli_fetch_assoc($user_query);

/* Total Posts */

$post_count = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM posts
WHERE user_id='$user_id'
"));

/* Followers */

$follower_count = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM followers
WHERE following_user_id='$user_id'
"));

/* Following */

$following_count = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM followers
WHERE follower_user_id='$user_id'
"));

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>
<?php echo $user['full_name']; ?>
</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">

<style>



.profile-card{

background:#fff;
border-radius:15px;
padding:30px;
box-shadow:0 0 10px rgba(0,0,0,.1);

}

.profile-img{

width:140px;
height:140px;
border-radius:50%;
object-fit:cover;
border:4px solid #0d6efd;

}

.stats{

display:flex;
justify-content:center;
gap:50px;
margin-top:20px;

}

.stats h5{

margin:0;

}

.stats p{
    margin:0;
    color:#6c757d;
}

.bio{
    margin-top:20px;
    background:#f8f9fa;
    padding:15px;
    border-radius:10px;
    transition:.3s;
}

</style>

</head>

<body>

<?php include './../includes/navbar.php'; ?>

<div class="container mt-5">

<div class="container mt-4">

    <a href="home.php" class="btn btn-secondary">
        ← Back
    </a>

</div>

<div class="profile-card text-center">

<img
src="../uploads/profile/<?php echo $user['profile_pic']; ?>"
class="profile-img">

<h2 class="mt-3">

<?php echo $user['full_name']; ?>

</h2>

<h6 class="text-muted">

@<?php echo $user['username']; ?>

</h6>

<?php

if($_SESSION['user_id'] != $user['user_id']){

$check_follow = mysqli_query($conn,"
SELECT *
FROM followers
WHERE follower_user_id='".$_SESSION['user_id']."'
AND following_user_id='".$user['user_id']."'
");

?>

<form
class="followForm mt-3"
action="backend/follow_ajax.php"
method="POST">

<input
type="hidden"
name="following_user_id"
value="<?php echo $user['user_id']; ?>">

<button
type="submit"
class="btn btn-primary followBtn">

<?php

if(mysqli_num_rows($check_follow)>0){

echo "Following";

}else{

echo "Follow";

}

?>

</button>

</form>

<?php

}

?>

<div class="stats">

<div>

<a
href="my_posts.php?user_id=<?php echo $user['user_id']; ?>"
class="text-decoration-none profile-stat-link">

<h5>

<?php echo $post_count; ?>

</h5>

<p>Posts</p>

</a>

</div>
<div>

<h5>

<a
href="followers.php?user_id=<?php echo $user['user_id']; ?>"
class="text-dark text-decoration-none">

<?php echo $follower_count; ?>

</a>

</h5>

<p>Followers</p>

</div>

<div>

<h5>

<a
href="following.php?user_id=<?php echo $user['user_id']; ?>"
class="text-dark text-decoration-none">

<?php echo $following_count; ?>

</a>

</h5>

<p>Following</p>

</div>

</div>

<div class="bio">

<?php

if(empty($user['bio'])){

echo "No bio added.";

}else{

echo nl2br($user['bio']);

}

?>

</div>

<hr class="my-5">

<h3 class="mb-4">

Posts

</h3>

<?php

$posts = mysqli_query($conn,"
SELECT *
FROM posts
WHERE user_id='$user_id'
ORDER BY created_at DESC
");

if(mysqli_num_rows($posts)>0){

while($post=mysqli_fetch_assoc($posts)){

?>

<div class="card mb-4 shadow-sm">

<div class="card-body">

<p>

<?php echo nl2br($post['post_text']); ?>

</p>

<?php

if(!empty($post['post_image'])){

?>

<img
src="../uploads/posts/<?php echo $post['post_image']; ?>"
class="img-fluid rounded">

<?php

}

?>

<p class="text-muted mt-3">

<?php echo date("d M Y h:i A",strtotime($post['created_at'])); ?>

</p>

<?php

$likes = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM likes
WHERE post_id='".$post['post_id']."'
"));

$comments = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM comments
WHERE post_id='".$post['post_id']."'
"));

?>

<div class="d-flex justify-content-between">

<span>

❤️ <?php echo $likes; ?> Likes

</span>

<span>

💬 <?php echo $comments; ?> Comments

</span>

</div>

</div>

</div>

<?php

}

}else{

?>

<div class="alert alert-info">

No Posts Yet.

</div>

<?php

}

?>

</div>

<?php include './../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

document.querySelectorAll(".followForm").forEach(function(form){

form.addEventListener("submit",function(e){

e.preventDefault();

let formData = new FormData(form);

fetch("backend/follow_ajax.php",{

method:"POST",

body:formData

})

.then(res=>res.json())

.then(data=>{

form.querySelector(".followBtn").innerHTML=data.text;

});

});

});

</script>

</body>

</html>