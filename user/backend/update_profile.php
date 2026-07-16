<?php

session_start();

require './../../admin/config/config.php';

if(isset($_POST['update'])){

$user_id=$_SESSION['user_id'];

$full_name=mysqli_real_escape_string($conn,$_POST['full_name']);

$username=mysqli_real_escape_string($conn,$_POST['username']);

$bio=mysqli_real_escape_string($conn,$_POST['bio']);

$query=mysqli_query($conn,"
SELECT profile_pic
FROM users
WHERE user_id='$user_id'
");

$user=mysqli_fetch_assoc($query);

$image=$user['profile_pic'];

if(!empty($_FILES['profile_pic']['name'])){

$image=time()."_".$_FILES['profile_pic']['name'];

$tmp=$_FILES['profile_pic']['tmp_name'];

move_uploaded_file(
$tmp,
"./../../uploads/profile/".$image
);

}

mysqli_query($conn,"
UPDATE users
SET
full_name='$full_name',
username='$username',
bio='$bio',
profile_pic='$image'
WHERE user_id='$user_id'
");

$_SESSION['full_name']=$full_name;

$_SESSION['username']=$username;

header("Location: ../profile.php");

exit();

}