<?php

session_start();

require './../../admin/config/config.php';

if(isset($_POST['login'])){

    $email = mysqli_real_escape_string($conn,$_POST['email']);
    

    $password = $_POST['password'];

    $query = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE email='$email'
    ");

    if(mysqli_num_rows($query)>0){
         $row = mysqli_fetch_assoc($query);
        

        if(password_verify($password,$row['password'])){

            $_SESSION['user_id'] = $row['user_id'];

            $_SESSION['full_name'] = $row['full_name'];

            $_SESSION['username'] = $row['username'];

            $_SESSION['email'] = $row['email'];

            $_SESSION['profile_pic'] = $row['profile_pic'];

            header("Location: ../home.php");

            exit();

        }else{

            $_SESSION['login_error'] = "Incorrect Password.";
header("Location: ../login.php");
exit();

        }

    }else{

        $_SESSION['login_error'] = "Email Not Found.";
header("Location: ../login.php");
exit();

    }

}

?>