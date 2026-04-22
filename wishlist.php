
<?php
session_start();

if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

$userEmail = $_SESSION['user_email'];

$con = mysqli_connect("localhost","root","","pro1");
if(!$con){ die("Database connection failed"); }

/* FETCH WISHLIST PGs */

$query = mysqli_query($con,"
SELECT p.PGId,p.PGName,p.City,p.State,p.Image
FROM wishlist w
JOIN pgdetail p ON w.PGId = p.PGId
WHERE w.UserEmail = '$userEmail'
ORDER BY w.CreatedAt DESC
");
?>

<!DOCTYPE html>
<html>
<head>

<title>My Wishlist</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f5f7fb;
font-family:Segoe UI;
}

.pg-card{
background:white;
border-radius:16px;
overflow:hidden;
box-shadow:0 6px 20px rgba(0,0,0,.08);
transition:.3s;
}

.pg-card:hover{
transform:translateY(-5px);
box-shadow:0 15px 35px rgba(0,0,0,.15);
}

.pg-card img{
width:100%;
height:200px;
object-fit:cover;
}

.pg-card-body{
padding:15px;
}

</style>

</head>

<body>

<div class="container mt-4">

<h3 class="mb-4">❤️ My Wishlist</h3>

<div class="row">

<?php if(mysqli_num_rows($query)>0){ ?>

<?php while($pg=mysqli_fetch_assoc($query)){ ?>

<div class="col-md-4 mb-4">

<div class="pg-card">

<img src="uploads/pg/<?= $pg['Image'] ?>">

<div class="pg-card-body">

<h5><?= $pg['PGName'] ?></h5>

<p class="text-muted">
📍 <?= $pg['City'] ?>, <?= $pg['State'] ?>
</p>

<a href="pgdetails.php?id=<?= $pg['PGId'] ?>"
class="btn btn-primary btn-sm">
View PG
</a>

</div>

</div>

</div>

<?php } ?>

<?php } else { ?>

<p class="text-muted">No PGs saved in wishlist.</p>

<?php } ?>

</div>

<a href="index.php" class="btn btn-secondary mt-3">
← Back to Home
</a>

</div>

</body>
</html>

