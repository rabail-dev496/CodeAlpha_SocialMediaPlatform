<?php

session_start();
require './../../admin/config/config.php';

if(isset($_POST['post'])){
    $user_id = $_SESSION['user_id'];
    $post_text = mysqli_real_escape_string($conn, $_POST['post_text']);
    $post_image = "";
    $post_video = "";
    $post_type  = "image";
    if(!empty($_FILES['media']['name'])){
        $file_name = time()."_".basename($_FILES['media']['name']);
        $tmp_name  = $_FILES['media']['tmp_name'];
        $extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        $allowed_images = ['jpg','jpeg','png','gif','webp'];
        $allowed_videos = ['mp4','webm','ogg','mov'];
        if(in_array($extension, $allowed_images)){
            move_uploaded_file(
                $tmp_name,
                "../../uploads/posts/".$file_name
            );
            $post_image = $file_name;
            $post_type = "image";
        }
        elseif(in_array($extension, $allowed_videos)){
            move_uploaded_file(
                $tmp_name,
                "../../uploads/posts/".$file_name
            );
            $post_video = $file_name;
            $post_type = "video";
        }else{
           die("Unsupported file type.");

        }
    }
    mysqli_query($conn,"
        INSERT INTO posts
        (
            user_id,
            post_text,
            post_image,
            post_type,
            post_video
        )
        VALUES
        (
            '$user_id',
            '$post_text',
            '$post_image',
            '$post_type',
            '$post_video'
        )
    ");
    header("Location: ../feed.php");
    exit();
}
?>