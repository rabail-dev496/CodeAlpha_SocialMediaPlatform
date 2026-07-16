<?php
session_start();
require './../../admin/config/config.php';

$post_id = isset($_GET['post_id']) ? (int)$_GET['post_id'] : 0;

if($post_id==0){
    exit();
}

$comments = mysqli_query($conn,"
SELECT comments.*, users.username
FROM comments
INNER JOIN users
ON comments.user_id = users.user_id
WHERE comments.post_id='$post_id'
ORDER BY comments.created_at DESC
");

if(mysqli_num_rows($comments)>0){

while($row=mysqli_fetch_assoc($comments)){

?>

<div
class="comment-box d-flex justify-content-between align-items-start"
id="comment<?php echo $row['comment_id']; ?>">

<div class="flex-grow-1">

<strong>

<?php echo htmlspecialchars($row['username']); ?>

</strong>

<p class="commentText mb-1">

<?php echo nl2br(htmlspecialchars($row['comment'])); ?>

</p>

<small class="text-muted">

<?php echo date("d M Y h:i A",strtotime($row['created_at'])); ?>

</small>

</div>

<?php if($_SESSION['user_id']==$row['user_id']){ ?>

<div class="dropdown ms-2">

<button
class="btn btn-sm border-0 bg-transparent"
data-bs-toggle="dropdown"
style="font-size:22px;font-weight:bold;line-height:1;">

⋯

</button>

<ul class="dropdown-menu dropdown-menu-end shadow">

<li>

<a
href="#"
class="dropdown-item editComment"
data-id="<?php echo $row['comment_id']; ?>"
data-comment="<?php echo htmlspecialchars($row['comment']); ?>">

✏️ Edit Comment

</a>

</li>

<li><hr class="dropdown-divider"></li>

<li>

<a
href="#"
class="dropdown-item text-danger deleteComment"
data-id="<?php echo $row['comment_id']; ?>">

🗑 Delete Comment

</a>

</li>

</ul>

</div>

<?php } ?>

</div>

<?php

}

}else{

    echo '<p class="text-muted">No comments yet.</p>';

}