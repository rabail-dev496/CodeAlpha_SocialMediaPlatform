<?php
session_start();
require './../../admin/config/config.php';

if(isset($_POST['signup'])){
    
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $username  = mysqli_real_escape_string($conn, $_POST['username']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $password  = $_POST['password'];
    $confirm   = $_POST['confirm_password'];

    // Password Match
    if($password != $confirm){

    $_SESSION['password_error'] = "Passwords do not match.";

    header("Location: ../signup.php");
    exit();
}

    // Check username
    $check_username = mysqli_query($conn,
        "SELECT * FROM users WHERE username='$username'");

    if(mysqli_num_rows($check_username) > 0){

    $_SESSION['username_error'] = "Username already exists.";

    header("Location: ../signup.php");
    exit();
}

    // Check email
    $check_email = mysqli_query($conn,
        "SELECT * FROM users WHERE email='$email'");

    if(mysqli_num_rows($check_email) > 0){

    $_SESSION['email_error'] = "Email already exists.";

    header("Location: ../signup.php");
    exit();
}

    // Hash Password
    $hash_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert User
    // Insert User
$insert = mysqli_query($conn,"
    INSERT INTO users(full_name,username,email,password)
    VALUES('$full_name','$username','$email','$hash_password')
");

if($insert){

    // New user ki ID
    $user_id = mysqli_insert_id($conn);

    // New user ka data nikal lo
    $query = mysqli_query($conn,"
        SELECT *
        FROM users
        WHERE user_id='$user_id'
    ");

    $row = mysqli_fetch_assoc($query);

    // Session set karo
    $_SESSION['user_id'] = $row['user_id'];
    $_SESSION['full_name'] = $row['full_name'];
    $_SESSION['username'] = $row['username'];
    $_SESSION['email'] = $row['email'];
    $_SESSION['profile_pic'] = $row['profile_pic'];

    // Seedha Home Page
    header("Location: ../home.php");
    exit();

}else{

    echo "Signup Failed!";

}

}
?>