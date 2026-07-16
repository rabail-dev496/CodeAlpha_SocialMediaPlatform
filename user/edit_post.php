<?php

session_start();
require './../admin/config/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(!isset($_GET['post_id'])){
    header("Location: feed.php");
    exit();
}

$post_id = (int)$_GET['post_id'];

$query = mysqli_query($conn,"
SELECT *
FROM posts
WHERE post_id='$post_id'
AND user_id='".$_SESSION['user_id']."'
LIMIT 1
");

if(mysqli_num_rows($query)==0){
    header("Location: feed.php");
    exit();
}

$post = mysqli_fetch_assoc($query);

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Edit Post</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
<style>

body{

background:#f5f5f5;
transition:.3s;

}

.edit-box{
    width:700px;
    margin:50px auto;
    background:#fff;
    padding:25px;
    border-radius:12px;
    box-shadow:0 0 10px rgba(0,0,0,.1);
}

.post-image{
    width:100%;
    max-height:350px;
    object-fit:cover;
    border-radius:10px;
    margin-top:10px;
}

</style>

</head>

<body>

<?php include './../includes/navbar.php'; ?>

<div class="edit-box">

<h3 class="mb-4">Edit Post</h3>

<form
action="backend/update_post.php"
method="POST"
enctype="multipart/form-data">

<input
type="hidden"
name="post_id"
value="<?php echo $post['post_id']; ?>">

<div class="mb-3">

<label>Post Text</label>

<textarea
name="post_text"
class="form-control"
rows="5"
required><?php echo htmlspecialchars($post['post_text']); ?></textarea>

</div>

<?php

if(!empty($post['post_image'])){

?>

<div class="mb-3">

<label>Current Image</label>

<br>

<img
src="../uploads/posts/<?php echo $post['post_image']; ?>"
class="post-image">

</div>

<?php

}

?>

<div class="mb-3">

<label>Change Image (Optional)</label>

<input
type="file"
name="post_image"
class="form-control"
accept="image/*">

</div>

<button
type="submit"
name="update_post"
class="btn btn-success">

Update Post

</button>

<a
href="feed.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>
<?php include './../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>