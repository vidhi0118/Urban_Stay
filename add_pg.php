<?php
session_start();

/* TEMP (if login not working, use this) */
// $_SESSION['owner_id'] = 1;

if (!isset($_SESSION['owner_id'])) {
    die("Please login first");
}

$con = mysqli_connect("localhost", "root", "", "pro1");
if(!$con){
    die("Database error");
}

$ownerId = $_SESSION['owner_id'];

/* ADD PG */
if(isset($_POST['add_pg'])){

    $pgname = $_POST['pgname'];
    $pgtype = $_POST['pgtype'] ?? '';
    $address = $_POST['address'] ?? '';
    $city = $_POST['city'];
    $state = $_POST['state'] ?? '';
    $pincode = $_POST['pincode'] ?? '';
    $facilities = $_POST['facilities'] ?? '';

    $image = $_FILES['image']['name'] ?? '';
    $tmp = $_FILES['image']['tmp_name'] ?? '';

    if(!empty($image)){
        if(!is_dir("uploads/pg")){
            mkdir("uploads/pg",0777,true);
        }
        move_uploaded_file($tmp,"uploads/pg/".$image);
    }

    mysqli_query($con,"
        INSERT INTO pgdetail 
        (OwnerId, PGName, PGType, Address, City, State, Pincode, Facilities, Image)
        VALUES
        ('$ownerId','$pgname','$pgtype','$address','$city','$state','$pincode','$facilities','$image')
    ") or die(mysqli_error($con));

    echo "<script>alert('PG Added Successfully!');</script>";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Add PG</title>
<link rel="stylesheet" href="bootstrap.min.css">
<style>

body{
    background: linear-gradient(135deg, #eef2ff, #f8fafc);
    font-family: 'Segoe UI', sans-serif;
}

/* CENTER CONTAINER */
.container-box{
    max-width: 600px;
    margin: auto;
    margin-top: 60px;
    background: white;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    animation: fadeIn 0.6s ease;
}

/* TITLE */
h3{
    text-align: center;
    margin-bottom: 25px;
    font-weight: 600;
    color: #111827;
}

/* INPUTS */
.form-control{
    border-radius: 10px;
    padding: 12px;
    border: 1px solid #ddd;
    transition: 0.3s;
}

.form-control:focus{
    border-color: #4f46e5;
    box-shadow: 0 0 8px rgba(79,70,229,0.2);
}

/* BUTTON */
.btn-primary{
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    background: #4f46e5;
    border: none;
    font-weight: 600;
    transition: 0.3s;
}

.btn-primary:hover{
    background: #4338ca;
    transform: scale(1.03);
}

/* FILE INPUT */
input[type="file"]{
    padding: 10px;
}

/* ANIMATION */
@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

</style>
</head>

<body>
<div class="container-box">
<h3>Add PG</h3>

<form method="post" enctype="multipart/form-data" class="w-50">

<input type="text" name="pgname" placeholder="PG Name" required class="form-control mb-2">
<br>
<select name="pgtype" class="form-control mb-2">
  <option value="">Select PG Type</option>
  <option value="Boys">Boys</option>
  <option value="Girls">Girls</option>
  <option value="Co-ed">Co-living</option>
</select>
<br>
<input type="text" name="address" placeholder="Address" class="form-control mb-2">
<br>
<input type="text" name="city" placeholder="City" required class="form-control mb-2">
<br>
<input type="text" name="state" placeholder="State" class="form-control mb-2">
<br>
<input type="text" name="pincode" placeholder="Pincode" class="form-control mb-2">
<br>
<input type="text" name="facilities" placeholder="Facilities" class="form-control mb-2">
<br>
<input type="file" name="image" class="form-control mb-2">
<br>
<button name="add_pg" class="btn btn-primary">Add PG</button>

</form>
</div>
</body>
</html>