
<?php
session_start();

if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

$con = mysqli_connect("localhost","root","","pro1");
if(!$con){ die("Database connection failed"); }

$userEmail = $_SESSION['user_email'];

/* FETCH USER */

$q = mysqli_query($con,"
SELECT Name,Email,MobileNo,ProfileImage
FROM regi
WHERE Email='$userEmail'
");

$user = mysqli_fetch_assoc($q);

/* UPDATE PROFILE */

if(isset($_POST['update_profile'])){

$name = mysqli_real_escape_string($con,$_POST['name']);
$mobile = mysqli_real_escape_string($con,$_POST['mobile']);

if(!empty($_FILES['photo']['name'])){

$photoName = time().'_'.basename($_FILES['photo']['name']);

$uploadDir = __DIR__ . "/uploads/users/";
$uploadFile = $uploadDir . $photoName;

/* DELETE OLD PHOTO */

if(!empty($user['ProfileImage'])){
$oldFile = $uploadDir.$user['ProfileImage'];
if(file_exists($oldFile)){
unlink($oldFile);
}
}

/* UPLOAD NEW PHOTO */

if(move_uploaded_file($_FILES['photo']['tmp_name'],$uploadFile)){

mysqli_query($con,"
UPDATE regi
SET Name='$name',
MobileNo='$mobile',
ProfileImage='$photoName'
WHERE Email='$userEmail'
");

$_SESSION['user_photo']=$photoName;

}

}else{

mysqli_query($con,"
UPDATE regi
SET Name='$name',
MobileNo='$mobile'
WHERE Email='$userEmail'
");

}

header("Location:user_dashboard.php");
exit();
}
?>



<!DOCTYPE html>
<html>
<head>

<title>Edit Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
background:#f5f7fb;
font-family:Segoe UI;
}

.profile-card{
max-width:500px;
margin:auto;
background:white;
padding:30px;
border-radius:16px;
box-shadow:0 8px 25px rgba(0,0,0,.08);
text-align:center;
}

.profile-img{
width:100px;
height:100px;
border-radius:50%;
object-fit:cover;
border:4px solid #eee;
margin-bottom:15px;
}

</style>

</head>

<body>

<div class="container mt-5">

<div class="profile-card">

<h4 class="mb-4">Edit Profile</h4>

<img id="preview"
src="uploads/users/<?= $user['ProfileImage'] ?: 'default.png' ?>"
class="profile-img">

<form method="post" enctype="multipart/form-data">

<div class="mb-3 text-start">

<label>Name</label>

<input type="text"
name="name"
value="<?= $user['Name'] ?>"
class="form-control"
required>

</div>

<div class="mb-3 text-start">

<label>Email</label>

<input type="email"
value="<?= $user['Email'] ?>"
class="form-control"
disabled>

</div>

<div class="mb-3 text-start">

<label>Mobile</label>

<input type="text"
name="mobile"
value="<?= $user['MobileNo'] ?>"
class="form-control">

</div>

<div class="mb-3 text-start">

<label>Profile Image</label>

<input type="file"
name="photo"
class="form-control"
onchange="previewImage(event)">

</div>

<button class="btn btn-primary"
name="update_profile">

Update Profile

</button>

<a href="user_dashboard.php"
class="btn btn-secondary">

Back

</a>

</form>

</div>

</div>

<script>

function previewImage(event){

var reader=new FileReader();

reader.onload=function(){
document.getElementById("preview").src=reader.result;
}

reader.readAsDataURL(event.target.files[0]);

}

</script>

</body>
</html>

