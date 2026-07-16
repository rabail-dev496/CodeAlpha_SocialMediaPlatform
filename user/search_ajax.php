<?php

session_start();
require './../admin/config/config.php';

$search = "";

if(isset($_GET['search'])){
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

$query = mysqli_query($conn,"
SELECT *
FROM users
WHERE full_name LIKE '%$search%'
OR username LIKE '%$search%'
ORDER BY full_name ASC
LIMIT 10
");

if(mysqli_num_rows($query) > 0){

    while($user = mysqli_fetch_assoc($query)){

        echo '

        <a href="view_profile.php?user_id='.$user['user_id'].'" class="list-group-item list-group-item-action">

            <div class="d-flex align-items-center">

                <img
                src="../uploads/profile/'.$user['profile_pic'].'"
                style="
                width:45px;
                height:45px;
                border-radius:50%;
                object-fit:cover;
                margin-right:10px;">

                <div>

                    <strong>'.$user['full_name'].'</strong><br>

                    <small class="text-muted">@'.$user['username'].'</small>

                </div>

            </div>

        </a>

        ';

    }

}else{

    echo '

    <div class="list-group-item">

        No users found.

    </div>

    ';

}

?>