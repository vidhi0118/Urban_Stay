<?php

session_start();

$con = mysqli_connect("localhost","root","","pro1");

if(!$con){
die("Database error");
}

$user = $_SESSION['user_email'] ?? '';

$universities = [
  "Parul University" => ["lat" => 22.2886, "lng" => 73.3639],
  "Charusat University" => ["lat" => 22.5987, "lng" => 72.8205],
  "Ahmedabad University" => ["lat" => 23.0421, "lng" => 72.5535]
];

$search     = $_GET['search'] ?? '';
$city       = $_GET['city'] ?? '';
$gender     = $_GET['gender'] ?? '';
$university = $_GET['university'] ?? '';

if ($university != '' && isset($universities[$university])) {
  $uLat = $universities[$university]['lat'];
  $uLng = $universities[$university]['lng'];
$user = $_SESSION['user_email'] ?? '';
 $query = "
SELECT p.*,
IFNULL(AVG(r.Rating),0) AS AvgRating,
MIN(ro.Amount) AS MinRent,

(
6371 * ACOS(
COS(RADIANS($uLat)) *
COS(RADIANS(p.latitude)) *
COS(RADIANS(p.longitude) - RADIANS($uLng)) +
SIN(RADIANS($uLat)) *
SIN(RADIANS(p.latitude))
)
) AS distance,

IF(w.PGId IS NULL,0,1) AS InWishlist

FROM pgdetail p

LEFT JOIN rating r ON p.PGId = r.PGId

LEFT JOIN room ro 
ON p.PGId = ro.PGId 
AND ro.IsVerified = 1

LEFT JOIN wishlist w
ON p.PGId = w.PGId
AND w.UserEmail='$user'

WHERE p.IsVerified = 1
";
} else {
  $query = "
SELECT p.*,
IFNULL(AVG(r.Rating),0) AS AvgRating,
MIN(ro.Amount) AS MinRent,
NULL AS distance,

IF(w.PGId IS NULL,0,1) AS InWishlist

FROM pgdetail p

LEFT JOIN rating r ON p.PGId = r.PGId

LEFT JOIN room ro 
ON p.PGId = ro.PGId 
AND ro.IsVerified = 1

LEFT JOIN wishlist w
ON p.PGId = w.PGId
AND w.UserEmail='$user'

WHERE p.IsVerified = 1
";
}

if($search!=''){
  $s=mysqli_real_escape_string($con,$search);
  $query.=" AND (p.PGName LIKE '%$s%' OR p.City LIKE '%$s%')";
}
if($city!=''){
  $c=mysqli_real_escape_string($con,$city);
  $query.=" AND p.City='$c'";
}
if($gender!=''){
  $g=mysqli_real_escape_string($con,$gender);
  $query.=" AND p.PGType='$g'";
}

$query .= " GROUP BY p.PGId";

if($university!=''){
  $query.=" ORDER BY distance ASC";
}

$result=mysqli_query($con,$query);
if(mysqli_num_rows($result)==0){
  echo "<p class='text-muted text-center'>No PGs found.</p>";
  exit;
}

while($pg=mysqli_fetch_assoc($result)){
?>
<div class="col-lg-4 col-md-6 mb-4 pg-item"
     data-lat="<?= $pg['latitude'] ?>"
     data-lng="<?= $pg['longitude'] ?>"
     data-name="<?= htmlspecialchars($pg['PGName']) ?>">

<div class="pg-card">

<div class="pg-image-wrapper">

<img src="uploads/pg/<?= $pg['Image'] ?>">

<span class="pg-gender"><?= $pg['PGType'] ?></span>

<?php if($pg['IsVerified']){ ?>
<span class="pg-verified">✔ Verified</span>
<?php } ?>

<button class="wishlist-btn <?= $pg['InWishlist'] ? 'active' : '' ?>"
data-pgid="<?= $pg['PGId'] ?>"
onclick="toggleWishlist(this)">

<i class="heart-icon">
<?= $pg['InWishlist'] ? '❤' : '♡' ?>
</i>

</button>

</div>

<div class="pg-card-body">

<h5 class="pg-title"><?= htmlspecialchars($pg['PGName']) ?></h5>

<p class="pg-location">
📍 <?= $pg['City'] ?>, <?= $pg['State'] ?>
</p>

<div class="pg-rating">
★★★★★
<span class="rating-num">(<?= number_format($pg['AvgRating'],1) ?>)</span>
</div>

<div class="pg-footer">

<span class="pg-price">
₹<?= $pg['MinRent'] ?? '—' ?>/month
</span>

<a href="pgdetails.php?id=<?= $pg['PGId'] ?>"
class="btn btn-primary btn-sm">
View Details
</a>

<a target="_blank"
href="https://www.google.com/maps?q=<?= urlencode($pg['PGName']) ?>@<?= $pg['latitude'] ?>,<?= $pg['longitude'] ?>"
class="btn btn-outline-secondary btn-sm">
📍 <?= $pg['PGName'] ?>
</a>

<a target="_blank"
href="https://www.google.com/maps/dir/?api=1&destination=<?= $pg['latitude'] ?>,<?= $pg['longitude'] ?>"
class="btn btn-success btn-sm">
🚗 Directions
</a>

</div>

</div>
</div>
</div>
<?php } ?>
<body>
<style>
 /* PG CARD */

.pg-card{
background:#fff;
border-radius:16px;
overflow:hidden;
box-shadow:0 6px 20px rgba(0,0,0,0.08);
transition:all .3s ease;
height:100%;
display:flex;
flex-direction:column;
}

.pg-card:hover{
transform:translateY(-6px);
box-shadow:0 15px 35px rgba(0,0,0,0.15);
}

/* IMAGE */

.pg-image-wrapper{
position:relative;
overflow:hidden;
}

.pg-image-wrapper img{
width:100%;
height:210px;
object-fit:cover;
transition:transform .4s ease;
}

.pg-card:hover img{
transform:scale(1.08);
}

/* BADGES */

.pg-verified{
position:absolute;
top:10px;
left:10px;
background:#22c55e;
color:white;
padding:4px 10px;
border-radius:20px;
font-size:12px;
}

.pg-gender{
position:absolute;
top:10px;
right:10px;
background:#2563eb;
color:white;
padding:4px 10px;
border-radius:20px;
font-size:12px;
}

/* WISHLIST HEART */

/* Wishlist Heart */

.wishlist-btn{
position:absolute;
bottom:10px;
right:10px;
background:white;
border:none;
width:38px;
height:38px;
border-radius:50%;
box-shadow:0 5px 12px rgba(0,0,0,.15);
display:flex;
align-items:center;
justify-content:center;
cursor:pointer;
transition:transform .2s;
}

.wishlist-btn:hover{
transform:scale(1.1);
}

.heart-icon{
font-size:18px;
color:#555;
transition:all .3s ease;
}

.wishlist-btn.active .heart-icon{
color:#e63946;
transform:scale(1.2);
}
/* CARD BODY */

.pg-card-body{
padding:16px;
flex:1;
display:flex;
flex-direction:column;
}

.pg-title{
font-size:18px;
font-weight:600;
margin-bottom:4px;
}

.pg-location{
font-size:14px;
color:#6b7280;
margin-bottom:6px;
}

/* RATING */

.pg-rating{
color:#f59e0b;
font-size:14px;
margin-bottom:8px;
}

.rating-num{
color:#555;
font-size:13px;
}

/* PRICE */

.pg-price{
font-size:18px;
font-weight:700;
color:#16a34a;
}

/* FOOTER */

.pg-footer{
display:flex;
flex-wrap:wrap;
align-items:center;
gap:6px;
margin-top:auto;
}

.pg-footer .btn{
font-size:12px;
padding:5px 10px;
}
</style>
<script>

function toggleWishlist(btn){

let pgid = btn.dataset.pgid;

fetch("wishlist_toggle.php",{
method:"POST",
headers:{
"Content-Type":"application/x-www-form-urlencoded"
},
body:"pgid="+pgid
})
.then(res=>res.text())
.then(data=>{

if(data==="login_required"){
alert("Please login first");
return;
}

if(data==="added"){
btn.classList.add("active");
btn.querySelector(".heart-icon").innerHTML="❤";
}

if(data==="removed"){
btn.classList.remove("active");
btn.querySelector(".heart-icon").innerHTML="♡";
}

});

}

</script>
</body>