<?php

if(session_status() == PHP_SESSION_NONE){
    session_start();
}



if(session_status() == PHP_SESSION_NONE){
    session_start();
}

if(!isset($conn)){

    require $_SERVER['DOCUMENT_ROOT']."/social_media/admin/config/config.php";

}





$notification_query = mysqli_query($conn,"
SELECT notifications.*, users.username
FROM notifications
INNER JOIN users
ON notifications.sender_id = users.user_id
WHERE receiver_id='".$_SESSION['user_id']."'
ORDER BY created_at DESC
LIMIT 10
");


$notification_count = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM notifications
WHERE receiver_id='".$_SESSION['user_id']."'
AND is_read='0'
"));

?>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">

<div class="container">

<a class="navbar-brand fw-bold" href="/social_media/user/home.php">
🌐 Social Media
</a>

<button
class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbarNav">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse" id="navbarNav">

<ul class="navbar-nav me-auto">

<li class="nav-item">
<a class="nav-link" href="/social_media/user/home.php">
Home
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/social_media/user/feed.php">
Feed
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/social_media/user/posts/create_post.php">
Create Post
</a>
</li>

<li class="nav-item">
<a class="nav-link" href="/social_media/user/profile.php">
Profile
</a>
</li>

</ul>

<!-- SEARCH -->

<div class="position-relative me-4">

<input
type="text"
id="search"
class="form-control"
placeholder="Search users...">

<div
id="searchResult"
class="list-group position-absolute w-100"
style="z-index:999;display:none;max-height:300px;overflow:auto;">

</div>

</div>

<div class="dropdown me-3">

<button
class="btn btn-light position-relative"
data-bs-toggle="dropdown">

🔔

<?php if($notification_count>0){ ?>

<span
class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">

<?php echo $notification_count; ?>

</span>

<?php } ?>

</button>

<ul
class="dropdown-menu dropdown-menu-end"
style="width:330px;max-height:400px;overflow:auto;">

<li class="dropdown-header">

Notifications

</li>

<?php

if(mysqli_num_rows($notification_query)>0){

while($notify=mysqli_fetch_assoc($notification_query)){

?>

<li>

<a
class="dropdown-item"
href="#">

<strong>

<?php echo $notify['username']; ?>

</strong>

<br>

<small>

<?php echo $notify['message']; ?>

</small>

<br>

<small class="text-muted">

<?php echo date("d M Y h:i A",strtotime($notify['created_at'])); ?>

</small>

</a>

</li>

<?php

}

}else{

?>

<li>

<span class="dropdown-item text-muted">

No notifications

</span>

</li>

<?php

}

?>

</ul>

</div>

<button
id="themeToggle"
class="btn btn-outline-light me-3">

🌙

</button>

<a
href="/social_media/user/backend/logout.php"
class="btn btn-danger">

Logout

</a>

</div>

</div>

</nav>

<script>

const search=document.getElementById("search");
const result=document.getElementById("searchResult");

search.addEventListener("keyup",function(){

let keyword=this.value;

fetch("/social_media/user/search_ajax.php?search="+keyword)

.then(response=>response.text())

.then(data=>{

result.innerHTML=data;

if(keyword.trim()==""){

result.style.display="none";

}else{

result.style.display="block";

}

});

});

document.addEventListener("click",function(e){

if(!search.contains(e.target) && !result.contains(e.target)){

result.style.display="none";

}

});

// Mark notifications as read
document.querySelector('[data-bs-toggle="dropdown"]').addEventListener("click", function () {

    fetch("/social_media/user/backend/read_notifications.php")
    .then(() => {

        let badge = document.querySelector(".badge");

        if(badge){
            badge.remove();
        }

    });

});

const toggle=document.getElementById("themeToggle");

// Load saved mode

if(localStorage.getItem("theme")=="dark"){

document.body.classList.add("dark-mode");

toggle.innerHTML="☀️";

}

// Toggle

toggle.addEventListener("click",function(){

document.body.classList.toggle("dark-mode");

if(document.body.classList.contains("dark-mode")){

localStorage.setItem("theme","dark");

toggle.innerHTML="☀️";

}else{

localStorage.setItem("theme","light");

toggle.innerHTML="🌙";

}

});

</script>