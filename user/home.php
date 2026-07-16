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

<title>Home</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="../assets/css/style.css" rel="stylesheet">
<style>

body{

background:#f5f5f5;
transition:.3s;

}

.dashboard-card{
    border:none;
    border-radius:15px;
    box-shadow:0 0 15px rgba(0,0,0,.08);
    transition:.3s;
}

.dashboard-card:hover{
    transform:translateY(-5px);
}

.dashboard-card h5{
    font-weight:600;
}

</style>

</head>

<body>

<?php include './../includes/navbar.php'; ?>

<div class="container mt-5">

<div class="text-center mb-5">

<h2>

Welcome,
<?php echo $_SESSION['full_name']; ?> 👋

</h2>

<p class="text-muted">

Manage your social media account from one place.

</p>

</div>

<div class="row g-4">

<div class="col-md-4">

<div class="card dashboard-card text-center p-4">

<h5>👤 My Profile</h5>

<p class="text-muted">

View and edit your profile.

</p>

<a
href="profile.php"
class="btn btn-primary">

Open Profile

</a>

</div>

</div>

<div class="col-md-4">

<div class="card dashboard-card text-center p-4">

<h5>📰 News Feed</h5>

<p class="text-muted">

See posts from users.

</p>

<a
href="feed.php"
class="btn btn-success">

Open Feed

</a>

</div>

</div>

<div class="col-md-4">

<div class="card dashboard-card text-center p-4">

<h5>➕ Create Post</h5>

<p class="text-muted">

Share your thoughts with everyone.

</p>

<a
href="posts/create_post.php"
class="btn btn-warning">

Create Post

</a>

</div>

</div>

</div>

<div class="row g-4 mt-2">

<div class="col-md-6">

<div class="card dashboard-card text-center p-4">

<h5>✏️ Edit Profile</h5>

<p class="text-muted">

Update your photo and bio.

</p>

<a
href="edit_profile.php"
class="btn btn-info text-white">

Edit Profile

</a>

</div>

</div>

<div class="col-md-6">

<div class="card dashboard-card text-center p-4">

<h5>🚪 Logout</h5>

<p class="text-muted">

Sign out from your account.

</p>

<a
href="backend/logout.php"
class="btn btn-danger">

Logout

</a>

</div>

</div>

</div>

</div>
<?php include './../includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

