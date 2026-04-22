<?php
session_start();
$con = mysqli_connect("localhost","root","","pro1");

$bookingId = intval($_GET['booking_id']);

/* ================= CURRENT BOOKING ================= */
$q = mysqli_query($con,"
SELECT b.*, 
       p.PGName, p.PGId, p.Latitude, p.Longitude,
       r.RoomNo, r.Amount AS CurrentPrice
FROM booking b
JOIN pgdetail p ON b.PGId=p.PGId
LEFT JOIN room r ON b.RoomId=r.RoomId
WHERE b.BookingId='$bookingId'
");

$current = mysqli_fetch_assoc($q);

$currentLat = $current['Latitude'] ?? 20.6100;
$currentLng = $current['Longitude'] ?? 72.9342;
$currentPrice = $current['CurrentPrice'] ?? 0;

/* ================= ALL PGS ================= */
$pgs = mysqli_query($con,"SELECT * FROM pgdetail");

/* DISTANCE FUNCTION */
function calculateDistance($lat1,$lon1,$lat2,$lon2){
    $R = 6371;
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    $a = sin($dLat/2)*sin($dLat/2) +
         cos(deg2rad($lat1))*cos(deg2rad($lat2))*
         sin($dLon/2)*sin($dLon/2);
    $c = 2*atan2(sqrt($a), sqrt(1-$a));
    return round($R*$c,2);
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Move to Another PG</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.pg-card{
    border-radius:16px;
    box-shadow:0 5px 15px rgba(0,0,0,.08);
    margin-bottom:30px;
}
.room-card{
    border-radius:12px;
    box-shadow:0 4px 12px rgba(0,0,0,.08);
    transition:.3s;
    cursor:pointer;
}
.room-card:hover{
    transform:translateY(-5px);
}
input[type="radio"]:checked + .room-card{
    border:2px solid #0d6efd;
    box-shadow:0 0 15px rgba(13,110,253,.4);
}
</style>
</head>
<body class="bg-light">

<div class="container my-5">

<h3 class="mb-4">Move to Another PG</h3>

<!-- CURRENT STAY -->
<div class="card p-4 mb-4 border-primary">
<h5>Current Stay</h5>
<hr>
<p><strong><?= $current['PGName'] ?></strong></p>
<p>Room <?= $current['RoomNo'] ?></p>
<p>₹<?= $currentPrice ?></p>
</div>

<!-- FILTER + SORT -->
<div class="card p-3 mb-4">
<div class="row g-3">
<div class="col-md-4">
<input type="number" id="minPrice" class="form-control" placeholder="Min Price">
</div>
<div class="col-md-4">
<select id="availability" class="form-select">
<option value="all">All</option>
<option value="Available">Available</option>
</select>
</div>
<div class="col-md-4">
<select id="sortPG" class="form-select">
<option value="none">Sort PG</option>
<option value="nearest">Nearest First</option>
<option value="farthest">Farthest First</option>
</select>
</div>
</div>
</div>

<form method="post" action="process_move.php">

<div id="pgContainer">

<?php while($pg=mysqli_fetch_assoc($pgs)){ 

$lat2 = $pg['Latitude'] ?? 20.6100;
$lng2 = $pg['Longitude'] ?? 72.9342;
$distance = calculateDistance($currentLat,$currentLng,$lat2,$lng2);

?>

<div class="pg-card bg-white p-4 pg-wrapper"
     data-distance="<?= $distance ?>">

<h5><?= $pg['PGName'] ?></h5>
<p class="text-muted"><?= $distance ?> km away</p>

<div class="row">

<?php
$rooms = mysqli_query($con,"
SELECT * FROM room
WHERE PGId='{$pg['PGId']}'
AND Availability='Available'
");

while($room=mysqli_fetch_assoc($rooms)){

$priceDiff = $room['Amount'] - $currentPrice;
?>

<div class="col-md-4 mb-3 room-wrapper">

<label style="width:100%;">
<input type="radio" name="room_id"
value="<?= $room['RoomId'] ?>"
data-price="<?= $room['Amount'] ?>"
data-availability="<?= $room['Availability'] ?>"
hidden required>

<div class="room-card bg-light p-3">

<img src="uploads/rooms/<?= $room['Image'] ?>"
class="img-fluid rounded mb-2"
style="height:140px; object-fit:cover;">

<h6>Room <?= $room['RoomNo'] ?></h6>
<p>₹<?= $room['Amount'] ?></p>

<?php if($priceDiff>0){ ?>
<p class="text-danger">+ ₹<?= $priceDiff ?> more</p>
<?php } elseif($priceDiff<0){ ?>
<p class="text-success">₹<?= abs($priceDiff) ?> cheaper</p>
<?php } else { ?>
<p>Same Price</p>
<?php } ?>

</div>
</label>

</div>

<?php } ?>

</div>
</div>

<?php } ?>

</div>

<input type="hidden" name="booking_id" value="<?= $bookingId ?>">

<button class="btn btn-primary mt-4">
Proceed to Payment
</button>

</form>

</div>

<script>
document.getElementById("minPrice").addEventListener("input",filterRooms);
document.getElementById("availability").addEventListener("change",filterRooms);
document.getElementById("sortPG").addEventListener("change",sortPGs);

function filterRooms(){
const min=+minPrice.value||0;
const status=availability.value;

document.querySelectorAll(".room-wrapper").forEach(wrapper=>{
const input=wrapper.querySelector("input");
const price=+input.dataset.price;
const avail=input.dataset.availability;

let show=true;
if(price<min) show=false;
if(status!=="all" && avail!==status) show=false;

wrapper.style.display=show?"block":"none";
});
}

function sortPGs(){
const sortValue=document.getElementById("sortPG").value;
const container=document.getElementById("pgContainer");
let cards=[...container.querySelectorAll(".pg-wrapper")];

if(sortValue==="none") return;

cards.sort((a,b)=>{
let distA=parseFloat(a.dataset.distance);
let distB=parseFloat(b.dataset.distance);
return sortValue==="nearest"?distA-distB:distB-distA;
});

cards.forEach(card=>container.appendChild(card));
}
</script>

</body>
</html>