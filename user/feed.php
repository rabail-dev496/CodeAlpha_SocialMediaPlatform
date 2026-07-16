<?php
session_start();
require './../admin/config/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$posts = mysqli_query($conn,"
SELECT posts.*, users.full_name, users.username, users.profile_pic
FROM posts
INNER JOIN users
ON posts.user_id = users.user_id
ORDER BY posts.created_at DESC
");
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Feed</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
<style>

body{
    background:#f5f5f5;
    transition:.3s;
}

body.dark-mode{
    background:#121212 !important;
}

.dark-mode .feed-box{
    color:#fff;
}

.dark-mode .login-box,
.dark-mode .signup-box{
    background:#1e1e1e;
    color:white;
}

.feed-box{
    width:700px;
    margin:40px auto;
}

.post-image{
    width:100%;
    max-height:550px;
    object-fit:contain;
    background:#000;
    border-radius:12px;
}

.video-wrapper{

position:relative;
overflow:hidden;
border-radius:12px;
background:#000;

}

.post-video{

width:100%;
max-height:650px;
object-fit:contain;
display:block;
background:#000;

}

.mute-btn{

position:absolute;
top:15px;
right:15px;

width:45px;
height:45px;

border:none;
border-radius:50%;

background:rgba(0,0,0,.55);

color:#fff;

font-size:20px;

z-index:100;

cursor:pointer;

}

.play-icon{

position:absolute;

left:50%;
top:50%;

transform:translate(-50%,-50%);

width:90px;
height:90px;

border-radius:50%;

display:flex;
justify-content:center;
align-items:center;

background:rgba(0,0,0,.45);

font-size:40px;

color:#fff;

opacity:0;

transition:.25s;

pointer-events:none;

}
.mute-btn:hover{
    background:#000;
}

</style>

</head>

<body>

<?php include './../includes/navbar.php'; ?>    

<div class="feed-box">

<h2 class="mb-4">Social Feed</h2>

<a href="home.php" class="btn btn-secondary mb-3">
Back Home
</a>

<?php

if(mysqli_num_rows($posts)>0){

while($row=mysqli_fetch_assoc($posts)){

?>

<div
class="post-card"
id="post<?php echo $row['post_id']; ?>">

<div class="d-flex align-items-center">

<img
src="../uploads/profile/<?php echo $row['profile_pic']; ?>"
class="profile">

<div class="ms-3">

<h5 class="mb-0">
<?php echo $row['full_name']; ?>
</h5>

<small class="text-muted">
@<?php echo $row['username']; ?>
</small>

</div>

<?php

if($_SESSION['user_id'] != $row['user_id']){

    $check_follow = mysqli_query($conn,"
    SELECT *
    FROM followers
    WHERE follower_user_id='".$_SESSION['user_id']."'
    AND following_user_id='".$row['user_id']."'
    ");

?>

<div class="ms-auto">

<form
class="followForm"
action="javascript:void(0);"
method="POST">

<input
type="hidden"
name="following_user_id"
value="<?php echo $row['user_id']; ?>">

<input
type="hidden"
name="follow"
value="1">

<button
type="submit"
class="btn btn-sm btn-primary followBtn">

<?php

if(mysqli_num_rows($check_follow)>0){

    echo "Following";

}else{

    echo "Follow";

}

?>

</button>

</form>

</div>

<?php

}

?>

<?php

if($_SESSION['user_id'] == $row['user_id']){

?>

<div class="ms-auto dropdown">

<button
class="btn btn-light border-0"
type="button"
data-bs-toggle="dropdown">

⋮

</button>

<ul class="dropdown-menu">

<li>

<a
class="dropdown-item"
href="edit_post.php?post_id=<?php echo $row['post_id']; ?>">

✏️ Edit Post

</a>

</li>

<li>

<a
class="dropdown-item text-danger"
href="backend/delete_post.php?post_id=<?php echo $row['post_id']; ?>"
onclick="return confirm('Delete this post?');">

🗑 Delete Post

</a>

</li>

</ul>

</div>

<?php

}

?>

</div>

<hr>

<p>

<?php echo nl2br($row['post_text']); ?>

</p>

<?php

// Image Post
if($row['post_type'] == "image" && !empty($row['post_image'])){

?>

<img
src="../uploads/posts/<?php echo $row['post_image']; ?>"
class="post-image">

<?php

}

// Video Post
elseif($row['post_type'] == "video" && !empty($row['post_video'])){

?>

<div class="video-wrapper">

<video
class="post-video"
loop
playsinline>

<source
src="../uploads/posts/<?php echo $row['post_video']; ?>"
type="video/mp4">

</video>

<button class="mute-btn">🔊</button>

<div class="play-icon">
▶
</div>

</div>

<?php

}

?>

<p class="text-muted mt-3">

<?php echo date("d M Y h:i A",strtotime($row['created_at'])); ?>

</p>


<?php

$like_count = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM likes
WHERE post_id='".$row['post_id']."'
"));

$user_like = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM likes
WHERE post_id='".$row['post_id']."'
AND user_id='".$_SESSION['user_id']."'
"));

?>

<form class="likeForm">

<input
type="hidden"
name="post_id"
value="<?php echo $row['post_id']; ?>">

<button
type="submit"
class="btn btn-outline-danger btn-sm likeBtn">

<?php
if($user_like>0){
    echo "❤️ Liked";
}else{
    echo "🤍 Like";
}
?>

</button>

<span class="ms-2 likeCount">

<?php echo $like_count; ?> Likes

</span>

</form>

<hr>

<form
class="commentForm">

<input
type="hidden"
name="post_id"
value="<?php echo $row['post_id']; ?>">



<div class="mb-2">

<textarea
name="comment_text"
class="form-control"
rows="2"
placeholder="Write a comment..."
required></textarea>

</div>

<button
type="submit"
class="btn btn-primary btn-sm">

Comment

</button>

</form>


<?php

$comment_count = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM comments
WHERE post_id='".$row['post_id']."'
"));

?>

<p
class="viewComments"
data-post="<?php echo $row['post_id']; ?>"
data-count="<?php echo $comment_count; ?>"
style="cursor:pointer;font-weight:600;">

💬 View all <?php echo $comment_count; ?> comments

</p>

<div
class="commentsContainer"
style="display:none;">

</div>
</div>

<?php

}

}else{

?>

<div class="alert alert-info">

No posts available.

</div>

<?php

}

?>

</div>

<!-- Delete Comment Modal -->

<div
class="modal fade"
id="deleteCommentModal"
tabindex="-1">

<div class="modal-dialog modal-dialog-centered">

<div class="modal-content">

<div class="modal-header border-0">

<h5 class="modal-title text-danger">

Delete Comment

</h5>

<button
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>

<div class="modal-body text-center">

<p>

This action cannot be undone.

</p>

<input
type="hidden"
id="deleteCommentId">

</div>

<div class="modal-footer border-0">

<button
class="btn btn-secondary"
data-bs-dismiss="modal">

Cancel

</button>

<button
class="btn btn-danger"
id="confirmDeleteBtn">

Delete

</button>

</div>

</div>

</div>

</div>

<!-- Edit Comment Modal -->

<div
class="modal fade"
id="editCommentModal"
tabindex="-1">

<div class="modal-dialog">

<div class="modal-content">

<div class="modal-header">

<h5 class="modal-title">

✏ Edit Comment

</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>

<div class="modal-body">

<input
type="hidden"
id="editCommentId">

<textarea
id="editCommentText"
class="form-control"
rows="5">
</textarea>

</div>

<div class="modal-footer">

<button
class="btn btn-secondary"
data-bs-dismiss="modal">

Cancel

</button>

<button
class="btn btn-primary"
id="saveCommentBtn">

Save Changes

</button>

</div>

</div>

</div>

</div>

<?php include './../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>


document.addEventListener("DOMContentLoaded",function(){

    // ================= FOLLOW =================

    document.querySelectorAll(".followForm").forEach(function(form){

        form.addEventListener("submit",function(e){

            e.preventDefault();

            fetch("backend/follow_ajax.php",{
                method:"POST",
                body:new FormData(form)
            })

            .then(res=>res.text())

            .then(data=>{

                console.log("FOLLOW RESPONSE:");
                console.log(data);

                

                let json=JSON.parse(data);

                if(json.status=="success"){

    let btn = form.querySelector(".followBtn");

    console.log(btn);

    btn.innerText = json.text;

    
}

            })

            .catch(err=>{

                console.log("FOLLOW ERROR:");
                console.log(err);

            });

        });

    });


    // ================= COMMENT =================

    document.querySelectorAll(".commentForm").forEach(function(form){

        form.addEventListener("submit",function(e){

            e.preventDefault();

            fetch("backend/comment_ajax.php",{
                method:"POST",
                body:new FormData(form)
            })

            .then(res=>res.text())

            .then(data=>{

                console.log("COMMENT RESPONSE:");
                console.log(data);

                

                let json=JSON.parse(data);

                if(json.status=="success"){

    let post = form.closest(".post-card");
    let container = post.querySelector(".commentsContainer");

    if(container.innerHTML.includes("No comments yet.")){
        container.innerHTML = "";
    }

    container.insertAdjacentHTML("afterbegin",`
        <div class="comment-box">
            <strong>${json.username}</strong><br>
            ${json.comment}<br>
            <small class="text-muted">${json.time}</small>
        </div>
    `);

    let viewBtn = post.querySelector(".viewComments");

    let count = parseInt(viewBtn.dataset.count || 0);

count++;

viewBtn.dataset.count = count;
viewBtn.innerHTML = "💬 View all " + count + " comments";

    form.reset();
}
            })

            .catch(err=>{

                console.log("COMMENT ERROR:");
                console.log(err);

            });

        });

    });

});


// ================= VIEW COMMENTS =================

document.querySelectorAll(".viewComments").forEach(function(btn){

    btn.addEventListener("click",function(){

        let post_id = btn.dataset.post;
        let container = btn.nextElementSibling;

        // Hide comments if already visible
        if(container.style.display=="block"){

            container.style.display="none";
            btn.innerHTML = "💬 View all " + btn.dataset.count + " comments";

            return;
        }

        fetch("backend/load_comments.php?post_id="+post_id)

        .then(res=>res.text())

        .then(data=>{

            container.innerHTML = data;
            container.style.display = "block";

            btn.innerHTML = "🔼 Hide comments";

        })

        .catch(err=>console.log(err));

    });

});

</script>

<script>
window.addEventListener("beforeunload", function () {
    localStorage.setItem("scrollPosition", window.scrollY);
});

window.addEventListener("load", function () {
    let scrollPosition = localStorage.getItem("scrollPosition");

    if (scrollPosition !== null) {
        window.scrollTo(0, parseInt(scrollPosition));
        localStorage.removeItem("scrollPosition");
    }
});

// ================= LIKE =================

document.querySelectorAll(".likeForm").forEach(function(form){

    form.addEventListener("submit",function(e){

        e.preventDefault();

        fetch("backend/like_process.php",{
            method:"POST",
            body:new FormData(form)
        })

        .then(res=>res.json())

        .then(json=>{

            if(json.status=="success"){

                let btn = form.querySelector(".likeBtn");
                let count = form.querySelector(".likeCount");

                if(json.liked){

                    btn.innerHTML = "❤️ Liked";

                }else{

                    btn.innerHTML = "🤍 Like";

                }

                count.innerHTML = json.count + " Likes";

            }

        });

    });

});

// ================= EDIT & DELETE COMMENTS =================

// ================= COMMENT MODALS =================

let editModal =
new bootstrap.Modal(document.getElementById("editCommentModal"));

let deleteModal =
new bootstrap.Modal(document.getElementById("deleteCommentModal"));


// OPEN EDIT

document.addEventListener("click",function(e){

if(e.target.classList.contains("editComment")){

e.preventDefault();

document.getElementById("editCommentId").value =
e.target.dataset.id;

document.getElementById("editCommentText").value =
e.target.dataset.comment;

editModal.show();

}

});


// SAVE EDIT

document
.getElementById("saveCommentBtn")
.addEventListener("click",function(){

let id =
document.getElementById("editCommentId").value;

let comment =
document.getElementById("editCommentText").value;

fetch("backend/edit_comment.php",{

method:"POST",

headers:{
"Content-Type":"application/x-www-form-urlencoded"
},

body:
"comment_id="+id+
"&comment="+encodeURIComponent(comment)

})

.then(res=>res.json())

.then(json=>{

if(json.status=="success"){

document.querySelector(
"#comment"+id+" .commentText"
).innerHTML=json.comment;

document.querySelector(
'.editComment[data-id="'+id+'"]'
).dataset.comment=comment;

editModal.hide();

}else{

alert("Unable to update.");

}

});

});


// OPEN DELETE

document.addEventListener("click",function(e){

if(e.target.classList.contains("deleteComment")){

e.preventDefault();

document.getElementById("deleteCommentId").value =
e.target.dataset.id;

deleteModal.show();

}

});


// CONFIRM DELETE

document
.getElementById("confirmDeleteBtn")
.addEventListener("click",function(){

let id =
document.getElementById("deleteCommentId").value;

fetch("backend/delete_comment.php",{

method:"POST",

headers:{
"Content-Type":"application/x-www-form-urlencoded"
},

body:"comment_id="+id

})

.then(res=>res.json())

.then(json=>{

if(json.status=="success"){

document
.getElementById("comment"+id)
.remove();

deleteModal.hide();

}else{

alert("Unable to delete.");

}

});

});


const videos = document.querySelectorAll(".post-video");

// Auto Play
const observer = new IntersectionObserver((entries)=>{

    entries.forEach(entry=>{

        const video = entry.target;

        if(entry.isIntersecting){

            videos.forEach(v=>{

                if(v!==video){

                    v.pause();

                }

            });

            video.play();

        }else{

            video.pause();

        }

    });

},{
    threshold:0.7
});

videos.forEach(video=>{

    observer.observe(video);

});


// Play Pause

videos.forEach(video=>{

    video.addEventListener("click",()=>{

        const icon =
        video.parentElement.querySelector(".play-icon");

        if(video.paused){

            video.play();

            icon.style.opacity="0";

        }else{

            video.pause();

            icon.innerHTML="▶";

            icon.style.opacity="1";

        }

    });

});


// Speaker

document.querySelectorAll(".mute-btn").forEach(btn=>{

    const video = btn.parentElement.querySelector("video");

    // Default Speaker ON
    video.muted = false;
    btn.innerHTML = "🔊";

    btn.addEventListener("click",(e)=>{

        e.stopPropagation();

        video.muted = !video.muted;

        btn.innerHTML = video.muted ? "🔇" : "🔊";

    });

});


</script>

</body>
</html>