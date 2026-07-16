<?php

session_start();
require './../../admin/config/config.php';

header('Content-Type: application/json');

if(!isset($_SESSION['user_id'])){
    echo json_encode([
        "status"=>"error"
    ]);
    exit();
}

$follower_user_id = $_SESSION['user_id'];
$following_user_id = (int)$_POST['following_user_id'];

$check = mysqli_query($conn,"
SELECT *
FROM followers
WHERE follower_user_id='$follower_user_id'
AND following_user_id='$following_user_id'
");

if(mysqli_num_rows($check)>0){

    // Unfollow

    mysqli_query($conn,"
    DELETE FROM followers
    WHERE follower_user_id='$follower_user_id'
    AND following_user_id='$following_user_id'
    ");

    echo json_encode([
        "status"=>"success",
        "text"=>"Follow"
    ]);
    exit();

}else{

    // Follow

    mysqli_query($conn,"
    INSERT INTO followers(follower_user_id,following_user_id)
    VALUES('$follower_user_id','$following_user_id')
    ");

    // Get follower username

    $user = mysqli_fetch_assoc(mysqli_query($conn,"
    SELECT username
    FROM users
    WHERE user_id='$follower_user_id'
    "));

    // Don't notify yourself

    if($follower_user_id != $following_user_id){

        $message = $user['username']." started following you.";

        mysqli_query($conn,"
        INSERT INTO notifications
        (
            sender_id,
            receiver_id,
            type,
            message
        )
        VALUES
        (
            '$follower_user_id',
            '$following_user_id',
            'follow',
            '$message'
        )
        ");

    }

    echo json_encode([
        "status"=>"success",
        "text"=>"Following"
    ]);
    exit();

}