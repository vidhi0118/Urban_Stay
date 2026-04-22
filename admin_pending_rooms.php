
<?php
$con=mysqli_connect("localhost","root","","pro1");

/* APPROVE NEW ROOM */
if(isset($_GET['approve_room'])){
  $id=$_GET['approve_room'];

  mysqli_query($con,"
    UPDATE room 
    SET IsVerified=1
    WHERE RoomId='$id'
  ");

  header("Location: admin_pending_rooms.php");
  exit();
}

/* APPROVE PRICE UPDATE */
if(isset($_GET['approve_price'])){
  $id=$_GET['approve_price'];

  mysqli_query($con,"
    UPDATE room 
    SET Amount=PendingAmount,
        PendingAmount=NULL
    WHERE RoomId='$id'
  ");

  header("Location: admin_pending_rooms.php");
  exit();
}

/* APPROVE DELETE */
if(isset($_GET['approve_delete'])){
  $id=$_GET['approve_delete'];

  $img=mysqli_query($con,"SELECT Image FROM room WHERE RoomId='$id'");
  $row=mysqli_fetch_assoc($img);

  if($row && file_exists("../uploads/rooms/".$row['Image'])){
    unlink("../uploads/rooms/".$row['Image']);
  }

  mysqli_query($con,"DELETE FROM room WHERE RoomId='$id'");

  header("Location: admin_pending_rooms.php");
  exit();
}

/* FETCH REQUESTS */
$rooms=mysqli_query($con,"
  SELECT r.*, p.PGName
  FROM room r
  JOIN pgdetail p ON r.PGId=p.PGId
  WHERE r.IsVerified=0
     OR r.PendingAmount IS NOT NULL
     OR r.DeleteRequest=1
");
?>

<!DOCTYPE html>
<html>
<head>

<title>Admin Room Approval</title>

<link rel="stylesheet" href="bootstrap.min.css">

<style>

body{
background:#f5f7fb;
font-family:'Segoe UI',sans-serif;
}

/* ROOM CARD */

.room-card{
border-radius:16px;
overflow:hidden;
background:white;
box-shadow:0 10px 30px rgba(0,0,0,0.12);
transition:.3s;
}

.room-card:hover{
transform:translateY(-6px);
box-shadow:0 20px 50px rgba(0,0,0,0.2);
}

.room-img{
width:100%;
height:200px;
object-fit:cover;
}

.room-body{
padding:18px;
}

.room-title{
font-size:20px;
font-weight:600;
}

.room-price{
font-weight:600;
color:#4f46e5;
}

.badge{
font-size:12px;
padding:6px 12px;
border-radius:20px;
}

.btn{
border-radius:8px;
}

</style>

</head>

<body>

<div class="container mt-4">

<h3 class="mb-4">Room Approval Requests</h3>

<div class="row">

<?php while($r=mysqli_fetch_assoc($rooms)){ ?>

<div class="col-md-4 mb-4">

<div class="room-card">

<img src="../uploads/rooms/<?= $r['Image'] ?>" class="room-img">

<div class="room-body">

<div class="room-title">
<?= $r['PGName'] ?> — Room <?= $r['RoomNo'] ?>
</div>

<div class="room-price mt-1">
₹<?= $r['Amount'] ?> / month
</div>

<div class="mt-2">

<?php if($r['IsVerified']==0){ ?>
<span class="badge bg-warning">New Room Pending</span>
<?php } ?>

<?php if($r['PendingAmount']){ ?>
<span class="badge bg-info">Price Update Request</span>
<?php } ?>

<?php if($r['DeleteRequest']){ ?>
<span class="badge bg-danger">Delete Request</span>
<?php } ?>

</div>

<?php if($r['PendingAmount']){ ?>
<div class="mt-2">
<strong>Pending Price:</strong>
₹<?= $r['PendingAmount'] ?>
</div>
<?php } ?>

<div class="mt-3">

<?php if($r['IsVerified']==0){ ?>
<a href="?approve_room=<?= $r['RoomId'] ?>" 
class="btn btn-success btn-sm">
Approve Room
</a>
<?php } ?>

<?php if($r['PendingAmount']){ ?>
<a href="?approve_price=<?= $r['RoomId'] ?>" 
class="btn btn-primary btn-sm">
Approve Price
</a>
<?php } ?>

<?php if($r['DeleteRequest']){ ?>
<a href="?approve_delete=<?= $r['RoomId'] ?>" 
class="btn btn-danger btn-sm">
Approve Delete
</a>
<?php } ?>

</div>

</div>
</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>

