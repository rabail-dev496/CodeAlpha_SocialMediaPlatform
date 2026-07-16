<?php

session_start();
require './../../admin/config/config.php';

header("Content-Type: application/json");

if(!isset($_SESSION['user_id'])){
    echo json_encode(["status"=>"error"]);
    exit();
}

$user_id = $_SESSION['user_id'];
$post_id = (int)$_POST['post_id'];

$check = mysqli_query($conn,"
SELECT *
FROM likes
WHERE post_id='$post_id'
AND user_id='$user_id'
");

if(mysqli_num_rows($check)>0){

    mysqli_query($conn,"
    DELETE FROM likes
    WHERE post_id='$post_id'
    AND user_id='$user_id'
    ");

    $liked = false;

}else{

    mysqli_query($conn,"
    INSERT INTO likes(post_id,user_id)
    VALUES('$post_id','$user_id')
    ");

    $liked = true;

    $user = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT username
    FROM users
    WHERE user_id='$user_id'
    "));

    $post = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT user_id
    FROM posts
    WHERE post_id='$post_id'
    "));

    if($post['user_id'] != $user_id){

        $message = $user['username']." liked your post.";

        mysqli_query($conn,"
        INSERT INTO notifications
        (sender_id,receiver_id,post_id,type,message)
        VALUES
        ('$user_id','".$post['user_id']."','$post_id','like','$message')
        ");

    }

}

$count = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM likes
WHERE post_id='$post_id'
"));

echo json_encode([
    "status"=>"success",
    "liked"=>$liked,
    "count"=>$count
]);
exit();