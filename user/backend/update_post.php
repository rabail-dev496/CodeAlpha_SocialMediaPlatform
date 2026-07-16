<?php

session_start();
require './../../admin/config/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: ../login.php");
    exit();
}

if(isset($_POST['update_post'])){

    $post_id = (int)$_POST['post_id'];
    $user_id = $_SESSION['user_id'];

    $post_text = mysqli_real_escape_string($conn,$_POST['post_text']);

    // Check post belongs to logged in user
    $check = mysqli_query($conn,"
    SELECT *
    FROM posts
    WHERE post_id='$post_id'
    AND user_id='$user_id'
    LIMIT 1
    ");

    if(mysqli_num_rows($check)==0){
        header("Location: ../feed.php");
        exit();
    }
 
    $post = mysqli_fetch_assoc($check);

    // New image uploaded
    if(!empty($_FILES['post_image']['name'])){

        // Delete old image
        if(!empty($post['post_image']) && file_exists("../../uploads/posts/".$post['post_image'])){

            unlink("../../uploads/posts/".$post['post_image']);

        }

        // Upload new image
        $new_image = time()."_".$_FILES['post_image']['name'];

        move_uploaded_file(
            $_FILES['post_image']['tmp_name'],
            "../../uploads/posts/".$new_image
        );

        mysqli_query($conn,"
        UPDATE posts
        SET
        post_text='$post_text',
        post_image='$new_image'
        WHERE post_id='$post_id'
        ");

    }else{

        // Update only text
        mysqli_query($conn,"
        UPDATE posts
        SET post_text='$post_text'
        WHERE post_id='$post_id'
        ");

    }

    header("Location: ../feed.php");
    exit();

}

?>