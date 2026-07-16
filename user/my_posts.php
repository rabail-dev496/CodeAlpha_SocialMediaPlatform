

<?php

session_start();
require './../admin/config/config.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

if(isset($_GET['user_id'])){

    $user_id = (int)$_GET['user_id'];

}else{

    $user_id = $_SESSION['user_id'];

}

/* Logged in User */

$user_query = mysqli_query($conn,"
SELECT *
FROM users
WHERE user_id='$user_id'
LIMIT 1
");

$user = mysqli_fetch_assoc($user_query);

/* Total Posts */

$post_count = mysqli_num_rows(mysqli_query($conn,"
SELECT *
FROM posts
WHERE user_id='$user_id'
"));

/* Get All Posts */

$posts = mysqli_query($conn,"
SELECT posts.*,

(
SELECT COUNT(*)
FROM likes
WHERE likes.post_id = posts.post_id
) AS total_likes,

(
SELECT COUNT(*)
FROM comments
WHERE comments.post_id = posts.post_id
) AS total_comments

FROM posts

WHERE posts.user_id='$user_id'

ORDER BY created_at DESC
");

?>
<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta
name="viewport"
content="width=device-width, initial-scale=1.0">

<title>My Posts</title>

<link
href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">

<link
href="../assets/css/style.css"
rel="stylesheet">

<style>

body{

background:#f5f5f5;

}

/* Page Header */

.page-header{

display:flex;
justify-content:space-between;
align-items:center;

margin-top:35px;
margin-bottom:30px;

}

.page-header h2{

font-weight:700;

}

/* Instagram Grid */

.posts-grid{

display:grid;

grid-template-columns:repeat(3,1fr);

gap:15px;

}

/* Post Card */

.post-item{

position:relative;

overflow:hidden;

border-radius:12px;

background:#fff;

cursor:pointer;

transition:.35s;

aspect-ratio:1/1;

box-shadow:0 5px 15px rgba(0,0,0,.08);

}



.post-overlay{

    cursor:pointer;

}

.post-item:hover{

transform:scale(.98);

}

/* Image */


.post-item:hover img{

transform:scale(1.08);

}

.post-item{

    position:relative;
    cursor:pointer;
    overflow:hidden;

}

.post-item img{

    width:100%;
    height:280px;
    object-fit:cover;
    display:block;
    cursor:pointer;

}

.post-item *{

    cursor:pointer !important;

}

.overlay{

    position:absolute;
    inset:0;
    background:rgba(0,0,0,.45);
    color:#fff;
    display:flex;
    justify-content:center;
    align-items:center;
    gap:30px;
    opacity:0;
    transition:.3s;
    cursor:pointer;

}

.post-item:hover .overlay{

    opacity:1;

}

.post-item,
.post-item img,
.post-item .overlay,
.post-item .overlay *{

    user-select:none;
    cursor:pointer !important;

}




/* No Image */

.no-image{

height:100%;

display:flex;

justify-content:center;
align-items:center;

padding:20px;

text-align:center;

font-weight:bold;

font-size:20px;

background:#ececec;
cursor:pointer;
    user-select:none;

}

/* Responsive */

@media(max-width:991px){

.posts-grid{

grid-template-columns:repeat(2,1fr);

}

}

@media(max-width:576px){

.posts-grid{

grid-template-columns:1fr;

}

}

/* Dark Mode */

body.dark-mode{

background:#121212 !important;

}

body.dark-mode .post-item{

background:#1f1f1f;

}

body.dark-mode .no-image{

background:#2a2a2a;
color:white;

}

body.dark-mode .page-header h2{

color:white;

}

</style>

</head>

<body>

<?php include './../includes/navbar.php'; ?>

<div class="container">

<div class="page-header">

<div>

<h2>

📸 My Posts

</h2>

<p class="text-muted">

<?php echo $post_count; ?> Posts

</p>

</div>

<div>

<a
href="profile.php"
class="btn btn-secondary">

← Back to Profile

</a>

</div>

</div>

<?php

if(mysqli_num_rows($posts)>0){

?>

<div class="posts-grid">

<?php

while($post=mysqli_fetch_assoc($posts)){

?>

<div
class="post-item"

data-postid="<?php echo $post['post_id']; ?>"

data-bs-toggle="modal"

data-bs-target="#postModal"

data-image="../uploads/posts/<?php echo $post['post_image']; ?>"

data-text="<?php echo htmlspecialchars($post['post_text'], ENT_QUOTES); ?>"

data-likes="<?php echo $post['total_likes']; ?>"

data-comments="<?php echo $post['total_comments']; ?>"

data-date="<?php echo date('d M Y h:i A',strtotime($post['created_at'])); ?>">

<?php

if(!empty($post['post_image'])){

?>

<img
src="../uploads/posts/<?php echo $post['post_image']; ?>">

<?php

}else{

?>

<div class="no-image">

<?php

echo nl2br(htmlspecialchars(substr($post['post_text'],0,120)));

?>

</div>

<?php

}

?>

<div class="overlay">

<div>

❤️

<?php echo $post['total_likes']; ?>

</div>

<div>

💬

<?php echo $post['total_comments']; ?>

</div>

</div>

</div>

<?php

}

?>

</div>

<?php

}else{

?>

<div class="alert alert-info mt-4">

<h5 class="mb-2">

No Posts Yet

</h5>

<p class="mb-0">

Create your first post to see it here.

</p>

</div>

<?php

}

?>

<!-- ================= POST MODAL ================= -->

<!-- ================= POST MODAL ================= -->

<div
class="modal fade"
id="postModal"
tabindex="-1">

<div class="modal-dialog modal-xl modal-dialog-centered">

<div class="modal-content">

<div class="modal-header">

<h5 class="modal-title">
📸 My Post
</h5>

<button
type="button"
class="btn-close"
data-bs-dismiss="modal">
</button>

</div>

<div class="modal-body">

<div class="row">

<!-- LEFT -->

<div class="col-lg-7 mb-3">

<img
id="modalImage"
src=""
class="img-fluid rounded w-100"
style="max-height:650px;object-fit:contain;">

</div>

<!-- RIGHT -->

<div class="col-lg-5">

<h5>Caption</h5>

<p id="modalText"></p>

<hr>

<div class="d-flex justify-content-between">

<button
id="showLikes"
class="btn btn-outline-danger btn-sm">

❤️
<span id="modalLikes">0</span>

Likes

</button>

<button
id="showComments"
class="btn btn-outline-primary btn-sm">

💬
<span id="modalComments">0</span>

Comments

</button>

</div>

<hr>

<p class="text-muted">

Posted On

<br>

<strong id="modalDate"></strong>

</p>

<hr>

<div
id="modalData"

style="max-height:300px;overflow:auto;">

<p class="text-center text-muted">

Click Likes or Comments

</p>

</div>

</div>

</div>

</div>

<div class="modal-footer">

<button
class="btn btn-secondary"
data-bs-dismiss="modal">

Close

</button>

</div>

</div>

</div>

</div>

<?php include './../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

let currentPost = 0;

const postModal = document.getElementById("postModal");

postModal.addEventListener("show.bs.modal", function(event){

    const card = event.relatedTarget;

    currentPost = card.getAttribute("data-postid");

    const image = card.getAttribute("data-image");
    const text = card.getAttribute("data-text");
    const likes = card.getAttribute("data-likes");
    const comments = card.getAttribute("data-comments");
    const date = card.getAttribute("data-date");

    const modalImage = document.getElementById("modalImage");

    if(image && image!="../uploads/posts/"){

        modalImage.src = image;
        modalImage.style.display = "block";

    }else{

        modalImage.style.display = "none";

    }

    document.getElementById("modalText").innerHTML = text;
    document.getElementById("modalLikes").innerHTML = likes;
    document.getElementById("modalComments").innerHTML = comments;
    document.getElementById("modalDate").innerHTML = date;

    document.getElementById("modalData").innerHTML =
    `<p class="text-center text-muted">
        Click Likes or Comments
    </p>`;

});

// ================= LOAD LIKES =================

document.getElementById("showLikes").addEventListener("click",function(){

    fetch("backend/load_post_likes.php?post_id="+currentPost)

    .then(res=>res.text())

    .then(data=>{

        document.getElementById("modalData").innerHTML=data;

    });

});

// ================= LOAD COMMENTS =================

document.getElementById("showComments").addEventListener("click",function(){

    fetch("backend/load_post_comments.php?post_id="+currentPost)

    .then(res=>res.text())

    .then(data=>{

        document.getElementById("modalData").innerHTML=data;

    });

});

</script>

<style>

/* ===========================
   MODAL DARK MODE
=========================== */

body.dark-mode .modal-content{

    background:#1e1e1e;
    color:#fff;
    border:1px solid #333;

}

body.dark-mode .modal-header{

    border-bottom:1px solid #333;

}

body.dark-mode .modal-footer{

    border-top:1px solid #333;

}

body.dark-mode #modalText{

    color:#eee;

}

body.dark-mode .text-muted{

    color:#bdbdbd !important;

}

body.dark-mode .btn-close{

    filter:invert(1);

}

</style>

</body>
</html>
