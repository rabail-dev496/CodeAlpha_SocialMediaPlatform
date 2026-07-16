<?php
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Create Post</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../../assets/css/style.css" rel="stylesheet">

<style>

body{
    background:#f5f5f5;
    transition:.3s;
}

.post-box{
    width:650px;
    margin:50px auto;
    background:#fff;
    padding:30px;
    border-radius:15px;
    box-shadow:0 5px 20px rgba(0,0,0,.08);
    transition:.3s;
}

/* ==========================
   DARK MODE
========================== */

body.dark-mode{
    background:#121212 !important;
}

body.dark-mode .post-box{
    background:#1e1e1e !important;
    color:#fff;
}

body.dark-mode textarea,
body.dark-mode input,
body.dark-mode .form-control{
    background:#2b2b2b !important;
    color:#fff !important;
    border:1px solid #444;
}

body.dark-mode textarea::placeholder,
body.dark-mode input::placeholder{
    color:#aaa;
}

body.dark-mode label,
body.dark-mode h3{
    color:#fff;
}

body.dark-mode .btn-secondary{
    background:#3a3a3a;
    border:none;
}

body.dark-mode .btn-secondary:hover{
    background:#4a4a4a;
}

</style>

</head>

<body>

<?php include './../../includes/navbar.php'; ?>

<div class="post-box">

<h3 class="text-center mb-4">
📝 Create New Post
</h3>

<form
action="../backend/post_process.php"
method="POST"
enctype="multipart/form-data">

<div class="mb-3">

<label class="form-label">
Write Something
</label>

<textarea
name="post_text"
class="form-control"
rows="6"
placeholder="Share your thoughts with everyone..."></textarea>

</div>

<div class="mb-4">

<label class="form-label">
Choose Image
</label>

<input
type="file"
name="media"
class="form-control"
accept="image/*,video/*">

</div>

<div class="d-flex justify-content-between">

<a
href="../home.php"
class="btn btn-secondary">

← Back

</a>

<button
type="submit"
name="post"
class="btn btn-primary">

📤 Publish Post

</button>

</div>

</form>

</div>

<?php include './../../includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>