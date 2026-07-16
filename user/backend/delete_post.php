<?php

session_start();
require './../../admin/config/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

if(isset($_GET['post_id'])){

    $post_id = (int)$_GET['post_id'];
    $user_id = $_SESSION['user_id'];

    // Check post belongs to logged-in user
    $query = mysqli_query($conn,"
    SELECT *
    FROM posts
    WHERE post_id='$post_id'
    AND user_id='$user_id'
    ");

    if(mysqli_num_rows($query)>0){

        $post = mysqli_fetch_assoc($query);

        // Delete image if exists
        if(!empty($post['post_image'])){

            $image_path = "../../uploads/posts/".$post['post_image'];

            if(file_exists($image_path)){
                unlink($image_path);
            }

        }

        // Delete comments
        mysqli_query($conn,"
        DELETE FROM comments
        WHERE post_id='$post_id'
        ");

        // Delete likes
        mysqli_query($conn,"
        DELETE FROM likes
        WHERE post_id='$post_id'
        ");

        // Delete post
        mysqli_query($conn,"
        DELETE FROM posts
        WHERE post_id='$post_id'
        ");

    }

}

header("Location: ../feed.php");
exit();

?>