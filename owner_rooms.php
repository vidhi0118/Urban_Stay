<?php
session_start();

if (!isset($_SESSION['owner_id'])) {
  header("Location: owner_login.php");
  exit();
}

$con = mysqli_connect("localhost", "root", "", "pro1");
if (!$con) {
  die("Database connection failed");
}

$ownerId = $_SESSION['owner_id'];
$pgid    = $_GET['pgid'] ?? '';
$action  = $_GET['action'] ?? 'view';

/* ===== SECURITY: PG MUST BELONG TO OWNER ===== */
$check = mysqli_query($con, "
  SELECT * FROM pgdetail 
  WHERE PGId='$pgid' AND OwnerId='$ownerId'
");

if (mysqli_num_rows($check) == 0) {
  die("Unauthorized access");
}

/* ===== ADD ROOM ===== */
if (isset($_POST['add_room'])) {

  $roomno = trim($_POST['roomno']);
  $amount = $_POST['amount'];

  $checkRoom = mysqli_query($con, "
    SELECT * FROM room 
    WHERE PGId='$pgid' AND RoomNo='$roomno'
  ");

  if (mysqli_num_rows($checkRoom) > 0) {
    $error = "Room number already exists for this PG!";
  } else {

    $image = $_FILES['image']['name'];
    $tmp   = $_FILES['image']['tmp_name'];

    if (!is_dir("uploads/rooms")) {
      mkdir("uploads/rooms", 0777, true);
    }

    move_uploaded_file($tmp, "uploads/rooms/" . $image);

    mysqli_query($con, "
      INSERT INTO room (PGId, RoomNo, Amount, Image, IsVerified)
      VALUES ('$pgid','$roomno','$amount','$image',0)
    ");

    header("Location: owner_rooms.php?pgid=$pgid&action=view");
    exit();
  }
}

/* ===== DELETE ROOM ===== */
if (isset($_GET['delete_id'])) {

  $rid = $_GET['delete_id'];

  $img = mysqli_query($con, "SELECT Image FROM room WHERE RoomId='$rid'");
  $row = mysqli_fetch_assoc($img);

  if ($row && file_exists("uploads/rooms/".$row['Image'])) {
    unlink("uploads/rooms/".$row['Image']);
  }

  mysqli_query($con, "
    DELETE FROM room 
    WHERE RoomId='$rid' AND PGId='$pgid'
  ");

  header("Location: owner_rooms.php?pgid=$pgid&action=view");
  exit();
}

/* ===== UPDATE ROOM ===== */
if (isset($_POST['update_room'])) {

  $rid    = $_POST['roomid'];
  $amount = $_POST['amount'];

  if (!empty($_FILES['image']['name'])) {

    $image = $_FILES['image']['name'];
    move_uploaded_file($_FILES['image']['tmp_name'], "uploads/rooms/".$image);

    mysqli_query($con, "
      UPDATE room 
      SET Amount='$amount', Image='$image'
      WHERE RoomId='$rid' AND PGId='$pgid'
    ");

  } else {

    mysqli_query($con, "
      UPDATE room 
      SET Amount='$amount'
      WHERE RoomId='$rid' AND PGId='$pgid'
    ");

  }

  header("Location: owner_rooms.php?pgid=$pgid&action=view");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Room Management</title>
<link rel="stylesheet" href="bootstrap.min.css">

<style>

/* PAGE */

body{
background:#f5f7fb;
font-family:'Segoe UI',sans-serif;
}

/* ACTION CARDS */

.action-card{
height:140px;
display:flex;
align-items:center;
justify-content:center;
flex-direction:column;
border-radius:18px;
background:white;
font-size:18px;
font-weight:600;
box-shadow:0 10px 25px rgba(0,0,0,0.1);
transition:all .3s ease;
}

.action-card:hover{
transform:translateY(-8px) scale(1.03);
box-shadow:0 20px 45px rgba(0,0,0,0.2);
background:#f3f4ff;
}

.action-card h5{
margin:0;
font-size:20px;
}

/* ADD ROOM CARD */

.add-card{
border-radius:18px;
background:white;
padding:30px;
box-shadow:0 15px 35px rgba(0,0,0,0.12);
max-width:800px;
margin:auto;
}

/* ROOM GRID */

.room-grid{
display:grid;
grid-template-columns:repeat(auto-fill,minmax(320px,1fr));
gap:30px;
}

/* ROOM ITEM */

.room-item{
width:100%;
}

/* ROOM CARD */

.room-card{
width:100%;
height:420px;
border-radius:18px;
background:white;
overflow:hidden;
box-shadow:0 15px 35px rgba(0,0,0,0.12);
transition:all .35s ease;
display:flex;
flex-direction:column;
}

.room-card:hover{
transform:translateY(-10px);
box-shadow:0 30px 60px rgba(0,0,0,0.25);
}

/* IMAGE */

.room-img{
width:100%;
height:220px;
object-fit:cover;
}

/* BODY */

.room-body{
flex:1;
padding:20px;
display:flex;
flex-direction:column;
justify-content:space-between;
}

.room-title{
font-size:22px;
font-weight:600;
}

.room-price{
font-size:18px;
font-weight:600;
color:#4f46e5;
margin-top:5px;
}

/* BUTTONS */

.btn{
border-radius:8px;
padding:6px 14px;
}

/* FORM */

.form-control{
border-radius:8px;
padding:10px;
}

/* BADGE */

.badge{
padding:7px 14px;
font-size:12px;
border-radius:20px;
}

</style>
</head>

<body>

<div class="container mt-4">

<h4 class="mb-4">Room Management</h4>

<div class="row g-4 mb-4">

<div class="col-md-3">
<a href="owner_rooms.php?pgid=<?php echo $pgid; ?>&action=add" class="text-decoration-none">
<div class="card action-card p-3 text-center">
<h5>➕ Add Room</h5>
</div>
</a>
</div>

<div class="col-md-3">
<a href="owner_rooms.php?pgid=<?php echo $pgid; ?>&action=view" class="text-decoration-none">
<div class="card action-card p-3 text-center">
<h5>👁 View Rooms</h5>
</div>
</a>
</div>

<div class="col-md-3">
<a href="owner_rooms.php?pgid=<?php echo $pgid; ?>&action=edit" class="text-decoration-none">
<div class="card action-card p-3 text-center">
<h5>✏ Update Room</h5>
</div>
</a>
</div>

<div class="col-md-3">
<a href="owner_rooms.php?pgid=<?php echo $pgid; ?>&action=delete" class="text-decoration-none">
<div class="card action-card p-3 text-center">
<h5>🗑 Delete Room</h5>
</div>
</a>
</div>

</div>

<?php if ($action == 'add') { ?>

<div class="card add-card p-4 shadow mb-4">

<h5 class="mb-3">Add Room</h5>

<form method="post" enctype="multipart/form-data">

<div class="mb-2">
<label>Room Number</label>
<input type="text" name="roomno" class="form-control" required>
</div>

<div class="mb-2">
<label>Monthly Rent</label>
<input type="number" name="amount" class="form-control" required>
</div>

<div class="mb-3">
<label>Room Image</label>
<input type="file" name="image" class="form-control" required>
</div>

<button type="submit" name="add_room" class="btn btn-primary">
Add Room
</button>

<a href="owner_rooms.php?pgid=<?php echo $pgid; ?>&action=view"
class="btn btn-secondary ms-2">
Back
</a>

</form>

</div>

<?php } ?>

<?php if ($action != 'add') {

$rooms = mysqli_query($con,"SELECT * FROM room WHERE PGId='$pgid'");
?>

<div class="room-grid">

<?php while ($r = mysqli_fetch_assoc($rooms)) { ?>

<div class="room-item">

<div class="room-card">

<img src="uploads/rooms/<?php echo htmlspecialchars($r['Image']); ?>" class="room-img">

<div class="room-body">

<div class="room-title">
Room <?php echo htmlspecialchars($r['RoomNo']); ?>
</div>

<div class="room-price">
₹ <?php echo $r['Amount']; ?> / month
</div>

<div class="mt-2">
<span class="badge <?php echo ($r['Availability']=='Available')?'bg-success':'bg-danger'; ?>">
<?php echo $r['Availability']; ?>
</span>
</div>

<?php if ($action == 'edit') { ?>

<form method="post" enctype="multipart/form-data" class="mt-3">

<input type="hidden" name="roomid" value="<?php echo $r['RoomId']; ?>">

<input type="number" name="amount"
value="<?php echo $r['Amount']; ?>"
class="form-control mb-2">

<input type="file" name="image" class="form-control mb-2">

<button name="update_room" class="btn btn-success btn-sm">
Update
</button>

</form>

<?php } ?>

<?php if ($action == 'delete') { ?>

<a href="owner_rooms.php?pgid=<?php echo $pgid; ?>&delete_id=<?php echo $r['RoomId']; ?>"
onclick="return confirm('Delete this room?');"
class="btn btn-danger btn-sm mt-2">
Delete
</a>

<?php } ?>

</div>
</div>

</div>

<?php } ?>

</div>

<?php } ?>

</div>

</body>
</html>