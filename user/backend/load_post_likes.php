<?php

session_start();
require './../../admin/config/config.php';

if(!isset($_GET['post_id'])){
    exit();
}

$post_id = (int)$_GET['post_id'];

$query = mysqli_query($conn,"
SELECT
users.user_id,
users.full_name,
users.username,
users.profile_pic
FROM likes
INNER JOIN users
ON likes.user_id = users.user_id
WHERE likes.post_id='$post_id'
ORDER BY users.full_name ASC
");

if(mysqli_num_rows($query)>0){

    while($row=mysqli_fetch_assoc($query)){

?>

<div class="d-flex align-items-center mb-3">

<img
src="../uploads/profile/<?php echo $row['profile_pic']; ?>"
style="
width:50px;
height:50px;
border-radius:50%;
object-fit:cover;
margin-right:12px;
">

<div class="flex-grow-1">

<strong>

<?php echo htmlspecialchars($row['full_name']); ?>

</strong>

<br>

<small class="text-muted">

@<?php echo htmlspecialchars($row['username']); ?>

</small>

</div>

<a
href="view_profile.php?user_id=<?php echo $row['user_id']; ?>"
class="btn btn-sm btn-outline-primary">

View

</a>

</div>

<hr>

<?php

    }

}else{

?>

<div class="text-center text-muted p-4">

❤️ No likes yet.

</div>

<?php

}

?>