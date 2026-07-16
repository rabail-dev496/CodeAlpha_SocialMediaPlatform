<?php

session_start();
require './../../admin/config/config.php';

header("Content-Type: application/json");

if(!isset($_SESSION['user_id'])){

    echo json_encode([
        "status"=>"error"
    ]);

    exit();

}

$user_id = $_SESSION['user_id'];

$comment_id = isset($_POST['comment_id'])
? (int)$_POST['comment_id']
: 0;

if($comment_id==0){

    echo json_encode([
        "status"=>"error"
    ]);

    exit();

}

/* Check ownership */

$check = mysqli_query($conn,"
SELECT *
FROM comments
WHERE comment_id='$comment_id'
AND user_id='$user_id'
");

if(mysqli_num_rows($check)==0){

    echo json_encode([
        "status"=>"error"
    ]);

    exit();

}

/* Delete */

mysqli_query($conn,"
DELETE FROM comments
WHERE comment_id='$comment_id'
");

echo json_encode([
    "status"=>"success"
]);

exit();

?>