<?php

session_start();
require './../../admin/config/config.php';

if(isset($_SESSION['user_id'])){

    mysqli_query($conn,"
    UPDATE notifications
    SET is_read='1'
    WHERE receiver_id='".$_SESSION['user_id']."'
    ");

}


echo "success";