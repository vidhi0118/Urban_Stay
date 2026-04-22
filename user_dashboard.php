<?php
session_start();

if (!isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}

$name = $_SESSION['user_name'] ?? 'User';
$userEmail = $_SESSION['user_email'];
$userPhoto = $_SESSION['user_photo'] ?? 'default.png';

$con = mysqli_connect("localhost","root","","pro1");
if(!$con){ die("Database connection failed"); }

/* AUTO EXPIRE FIX */
mysqli_query($con,"
UPDATE booking
SET Status='Expired'
WHERE EndDate IS NOT NULL
AND EndDate < CURDATE()
AND Status='Confirmed'
");

/* USER */
$userQ = mysqli_query($con,"
SELECT Name,Email,MobileNo FROM regi WHERE Email='$userEmail'
");
$userData = mysqli_fetch_assoc($userQ);

/* BOOKINGS */
$result = mysqli_query($con,"
SELECT b.*,p.PGName,p.City,r.RoomNo,r.Amount
FROM booking b
JOIN pgdetail p ON b.PGId = p.PGId
LEFT JOIN room r ON b.RoomId = r.RoomId
WHERE b.UserEmail = '$userEmail'
ORDER BY b.BookingDate DESC
");

$data=[];
$activeCount=0;
$expiredCount=0;

while($row=mysqli_fetch_assoc($result)){

    /* DATE FIX */
    if(!empty($row['StartDate']) && !empty($row['EndDate'])){
        $start = strtotime($row['StartDate']);
        $end   = strtotime($row['EndDate']);
    }else{
        $start = !empty($row['MoveInDate']) ? strtotime($row['MoveInDate']) : null;
        $end   = ($start && !empty($row['Duration'])) ? strtotime("+".$row['Duration']." days",$start) : null;
    }

    $today=time();

    if($start && $end && $today >= $start && $today <= $end){
        $activeCount++;
    }

    if($row['Status']=="Expired"){
        $expiredCount++;
    }

    $row['start_ts']=$start;
    $row['end_ts']=$end;

    $data[]=$row;
}

$totalBookings=count($data);
?>

<!DOCTYPE html>
<html>
<head>
<title>User Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{margin:0;background:#f5f7fb;font-family:Segoe UI;}
.dashboard{display:flex;}

/* SIDEBAR */
.sidebar{
width:230px;
background:#111827;
color:white;
padding:25px;
height:100vh;
position:fixed;
}
.sidebar a{
display:block;
color:#d1d5db;
padding:10px;
text-decoration:none;
border-radius:8px;
transition:.3s;
}
.sidebar a:hover{
background:#2563eb;
color:white;
transform:translateX(5px);
}
.sidebar a.active{
background:#2563eb;
color:white;
}

/* MAIN */
.main{
margin-left:230px;
padding:25px;
width:calc(100% - 230px);
}

/* CARDS */
.profile-card{
background:linear-gradient(135deg,#2563EB,#4F46E5);
color:white;
padding:25px;
border-radius:16px;
text-align:center;
}
.stat-card{
background:white;
padding:20px;
border-radius:16px;
text-align:center;
box-shadow:0 6px 20px rgba(0,0,0,.08);
}
.booking-card{
background:white;
padding:20px;
border-radius:16px;
box-shadow:0 8px 25px rgba(0,0,0,.08);
margin-bottom:15px;
}
.star-rating {
  font-size: 24px;
  cursor: pointer;
}

.star {
  color: #ccc; /* white/grey */
  transition: 0.2s;
}

.star.active {
  color: gold; /* yellow ⭐ */
}
</style>

</head>

<body>

<div class="dashboard">

<!-- SIDEBAR -->
<div class="sidebar">
<h4>Urban Stay</h4>

<a href="#" onclick="showDashboard(this)" class="active">Dashboard</a>
<a href="#" onclick="loadPage('wishlist.php',this)">Wishlist</a>
<a href="#" onclick="loadPage('pg_map.php',this)">PG Map</a>
<a href="#" onclick="loadPage('compare_rooms.php',this)">Compare Rooms</a>
<a href="#" onclick="loadPage('recommend_pg.php',this)">Smart Finder</a>
<a href="#" onclick="loadPage('profile_edit.php',this)">Profile</a>
<a href="logout.php">Logout</a>
</div>

<div class="main">

<!-- DASHBOARD CONTENT -->
<div id="dashboard-section">

<h3>Welcome, <?= htmlspecialchars($name) ?></h3>

<div class="alert alert-info mt-3">
<strong>Urban Stay Policy</strong><br>
• Free cancellation within 24 hours<br>
• ₹200 cancellation fee<br>
• ₹500 after stay<br>
• ₹300 moving PG<br>
</div>

<div class="row mt-4">

<div class="col-md-4">
<div class="profile-card">
<img src="uploads/users/<?= $userPhoto ?>" style="width:80px;height:80px;border-radius:50%;">
<h5><?= $userData['Name'] ?></h5>
<p><?= $userData['Email'] ?></p>
<p><?= $userData['MobileNo'] ?></p>
</div>
</div>

<div class="col-md-8">
<div class="row">
<div class="col-md-4"><div class="stat-card"><h6>Total</h6><h2><?= $totalBookings ?></h2></div></div>
<div class="col-md-4"><div class="stat-card text-success"><h6>Active</h6><h2><?= $activeCount ?></h2></div></div>
<div class="col-md-4"><div class="stat-card text-danger"><h6>Expired</h6><h2><?= $expiredCount ?></h2></div></div>
</div>
</div>

</div>

<h4 class="mt-5">My Stays</h4>

<?php foreach($data as $row){
$start=$row['start_ts'];
$end=$row['end_ts'];
$daysLeft = ($end)?ceil(($end-time())/86400):0;
?>

<div class="booking-card">
<h5><?= $row['PGName'] ?></h5>
<p><?= $row['City'] ?></p>

<p>
<?php if($start && $end){ ?>
<?= date('d M Y',$start) ?> - <?= date('d M Y',$end) ?>
<?php } else { echo "Dates not available"; } ?>
</p>

<p>
<?php if($end && $daysLeft>0){ echo "⏳ $daysLeft days remaining"; } else { echo "Expired"; } ?>
</p>
<form action="submit_rating.php" method="POST" class="mt-3">

  <input type="hidden" name="pg_id" value="<?= $row['PGId'] ?>">
  <input type="hidden" name="booking_id" value="<?= $row['BookingId'] ?>">
  <input type="hidden" name="user_email" value="<?= $_SESSION['user_email'] ?>">
  <input type="hidden" name="rating" id="rating_<?= $row['BookingId'] ?>">

  <!-- ⭐ Stars -->
  <div class="star-rating" data-id="<?= $row['BookingId'] ?>">
    <span class="star" data-value="1">★</span>
    <span class="star" data-value="2">★</span>
    <span class="star" data-value="3">★</span>
    <span class="star" data-value="4">★</span>
    <span class="star" data-value="5">★</span>
  </div>

  <!-- Review -->
  <textarea name="review" class="form-control mt-2" placeholder="Write review..."></textarea>

  <button type="submit" class="btn btn-sm btn-primary mt-2">
    Submit Review
  </button>

</form>
<div class="d-flex gap-2 flex-wrap mt-2">

<a href="receipt.php?booking_id=<?= $row['BookingId'] ?>" 
class="btn btn-sm btn-secondary">
Receipt
</a>

<?php if(strtolower($row['Status'])=="confirmed"){ ?>

<a href="#" 
onclick="loadPage('move_pg.php?booking_id=<?= $row['BookingId'] ?>', this)" 
class="btn btn-sm btn-warning">
Move PG
</a>

<a href="cancel_booking.php?booking_id=<?= $row['BookingId'] ?>" 
class="btn btn-sm btn-danger"
onclick="return confirm('Are you sure you want to cancel this booking?')">
Cancel
</a>

<?php } ?>

</div>
</div>

<?php } ?>

</div>

<!-- DYNAMIC CONTENT -->
<div id="dynamic-section" style="display:none;">
<iframe id="frame" style="width:100%;height:800px;border:none;border-radius:12px;"></iframe>
</div>

</div>
</div>

<script>

function showDashboard(el){
document.getElementById("dashboard-section").style.display="block";
document.getElementById("dynamic-section").style.display="none";

document.querySelectorAll(".sidebar a").forEach(a=>a.classList.remove("active"));
el.classList.add("active");
}

function loadPage(page, el){
document.getElementById("dashboard-section").style.display="none";
document.getElementById("dynamic-section").style.display="block";

document.getElementById("frame").src = page;

document.querySelectorAll(".sidebar a").forEach(a=>a.classList.remove("active"));
el.classList.add("active");
}

    document.querySelectorAll('.star-rating').forEach(ratingDiv => {

  const stars = ratingDiv.querySelectorAll('.star');
  const bookingId = ratingDiv.getAttribute('data-id');
  const input = document.getElementById('rating_' + bookingId);

  stars.forEach(star => {
    star.addEventListener('click', () => {

      const value = star.getAttribute('data-value');
      input.value = value;

      // Reset all
      stars.forEach(s => s.classList.remove('active'));

      // Fill selected stars
      stars.forEach(s => {
        if (s.getAttribute('data-value') <= value) {
          s.classList.add('active');
        }
      });

    });
  });

});

</script>

</body>
</html>