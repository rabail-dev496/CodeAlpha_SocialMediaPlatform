<?php

session_start();
require './../../admin/config/config.php';

if(!isset($_GET['post_id'])){
    exit();
}

$post_id = (int)$_GET['post_id'];

$query = mysqli_query($conn,"
SELECT
comments.comment,
comments.created_at,
users.user_id,
users.full_name,
users.username,
users.profile_pic
FROM comments
INNER JOIN users
ON comments.user_id = users.user_id
WHERE comments.post_id='$post_id'
ORDER BY comments.created_at DESC
");

if(mysqli_num_rows($query)>0){

    while($row=mysqli_fetch_assoc($query)){

?>

<div class="d-flex align-items-start mb-3">

    <img
    src="../uploads/profile/<?php echo $row['profile_pic']; ?>"
    style="
    width:45px;
    height:45px;
    border-radius:50%;
    object-fit:cover;
    margin-right:12px;">

    <div class="flex-grow-1">

        <div class="d-flex justify-content-between">

            <div>

                <strong>

                    <?php echo htmlspecialchars($row['full_name']); ?>

                </strong>

                <small class="text-muted">

                    @<?php echo htmlspecialchars($row['username']); ?>

                </small>

            </div>

            <small class="text-muted">

                <?php echo date("d M Y",strtotime($row['created_at'])); ?>

            </small>

        </div>

        <div class="mt-1">

            <?php echo nl2br(htmlspecialchars($row['comment'])); ?>

        </div>

    </div>

</div>

<hr>

<?php

    }

}else{

?>

<div class="text-center text-muted py-4">

💬 No comments yet.

</div>

<?php

}

?>