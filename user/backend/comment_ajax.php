<?php
error_reporting(E_ALL);
ini_set('display_errors',1);
session_start();
require './../../admin/config/config.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])){
    echo json_encode([
        "status"=>"error"
    ]);
    exit();
}

$user_id = $_SESSION['user_id'];
$post_id = isset($_POST['post_id']) ? (int)$_POST['post_id'] : 0;

$comment = isset($_POST['comment_text'])
    ? mysqli_real_escape_string($conn, $_POST['comment_text'])
    : "";

    if($post_id==0 || trim($comment)==""){
    echo json_encode([
        "status"=>"error",
        "message"=>"Invalid Request"
    ]);
    exit();
}

if(empty(trim($comment))){
    echo json_encode([
        "status"=>"error"
    ]);
    exit();
}

mysqli_query($conn,"
INSERT INTO comments(post_id,user_id,comment)
VALUES('$post_id','$user_id','$comment')
");

// Logged-in user's username

$username = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT username
FROM users
WHERE user_id='$user_id'
"));

// Find the owner of the post

$post = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT user_id
FROM posts
WHERE post_id='$post_id'
"));

$post_owner = $post['user_id'];

// Don't notify yourself

if($post_owner != $user_id){

    $message = $username['username']." commented on your post.";

    mysqli_query($conn,"
    INSERT INTO notifications
    (
        sender_id,
        receiver_id,
        post_id,
        type,
        message
    )
    VALUES
    (
        '$user_id',
        '$post_owner',
        '$post_id',
        'comment',
        '$message'
    )
    ");

}

echo json_encode([
    "status"=>"success",
    "username"=>$username['username'],
    "comment"=>nl2br(htmlspecialchars($comment)),
    "time"=>date("d M Y h:i A")
]);
exit();