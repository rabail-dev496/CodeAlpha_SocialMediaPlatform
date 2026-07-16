<?php

session_start();
require './../admin/config/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$search = "";

$result = "";

if(isset($_GET['search'])){

    $search = mysqli_real_escape_string($conn,$_GET['search']);

    $result = mysqli_query($conn,"
    SELECT *
    FROM users
    WHERE full_name LIKE '%$search%'
    OR username LIKE '%$search%'
    ORDER BY full_name ASC
    ");

}

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Search Users</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="../assets/css/style.css" rel="stylesheet">

</head>

<body>

<?php include './../includes/navbar.php'; ?>

<div class="container mt-5">

<h3 class="mb-4">

Search Result

</h3>

<?php

if(mysqli_num_rows($result)>0){

while($user=mysqli_fetch_assoc($result)){

?>

<div class="card mb-3">

<div class="card-body d-flex align-items-center">

<img

src="../uploads/profile/<?php echo $user['profile_pic']; ?>"

style="width:70px;height:70px;border-radius:50%;object-fit:cover;">

<div class="ms-3">

<h5 class="mb-1">

<?php echo $user['full_name']; ?>

</h5>

<p class="text-muted mb-2">

@<?php echo $user['username']; ?>

</p>

<a

href="view_profile.php?user_id=<?php echo $user['user_id']; ?>"

class="btn btn-primary btn-sm">

View Profile

</a>

</div>

</div>

</div>

<?php

}

}else{

?>

<div class="alert alert-warning">

No user found.

</div>

<?php

}

?>

</div>

<?php include './../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>