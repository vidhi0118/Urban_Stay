<?php
// Start session to access user data if needed
session_start();
// Connect to database
$con = mysqli_connect("localhost","root","","pro1");
// Check connection
if(!$con){
  die("Database connection failed");
}
// Get PG ID from URL
$pgid = $_GET['id'] ?? '';
if($pgid == ''){
  die("Invalid PG");
}
// Fetch PG details from database
$pgQuery = mysqli_query($con,"SELECT * FROM pgdetail WHERE PGId='$pgid'");
if(mysqli_num_rows($pgQuery) == 0){
  die("PG not found");
}

$pg = mysqli_fetch_assoc($pgQuery);
// Fetch verified rooms of that PG
$rooms = mysqli_query($con,"
  SELECT * FROM room 
  WHERE PGId='$pgid' AND IsVerified=1
");

$rating = $pg['Rating'] ?? 4.0;
$stars = floor($rating);

/* TEMP COORDINATES */
$lat = 20.6100;
$lng = 72.9342;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title><?php echo htmlspecialchars($pg['PGName']); ?> | Urban Stay</title>

<link rel="stylesheet" href="bootstrap.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

<!-- LEAFLET -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
:root{
  --bg-main:#0B0F14;
  --bg-card:#111827;
  --bg-soft:#1F2933;
  --text-main:#E5E7EB;
  --text-muted:#9CA3AF;
  --accent:#38BDF8;
  --success:#22C55E;
  --danger:#EF4444;
  --warning:#FACC15;
  --border-soft:rgba(255,255,255,0.06);
}

body{
  background:#F9FAFB;
  color:#111827;
  font-family:'Poppins',sans-serif;
}

/* HEADER */
.pg-header{
  background:#FFFFFF;
  border-radius:18px;
  overflow:hidden;
  box-shadow:0 6px 18px rgba(0,0,0,.08);
}

.pg-image{
  height:180px;
  width:100%;
  object-fit:cover;
  cursor:pointer;
}

.pg-info{
  padding:18px 22px;
  background:#FFFFFF;
}

.pg-title{
  font-size:22px;
  font-weight:600;
  color:#111827;
}

.pg-location{
  color:#2563EB;
  font-size:14px;
  cursor:pointer;
  text-decoration:underline;
}

.pg-rating{
  color:#F59E0B;
  font-size:14px;
}

/* FACILITIES */
.facility-badge{
  background:#E0F2FE;
  color:#0369A1;
  padding:5px 10px;
  border-radius:18px;
  font-size:12px;
  margin:4px 4px 0 0;
  display:inline-block;
}

/* MAP */
.map-section{
  display:none;
  margin-bottom:40px;
}
#map{
  height:340px;
  border-radius:14px;
  margin-top:10px;
  border:1px solid #E5E7EB;
}

/* FILTER */
.filter-box{
  background:#FFFFFF;
  padding:16px;
  border-radius:14px;
  margin-bottom:20px;
  box-shadow:0 4px 12px rgba(0,0,0,.06);
}

/* FORM */
.form-control,
.form-select{
  background:#FFFFFF;
  color:#111827;
  border:1px solid #D1D5DB;
}

.form-control::placeholder{
  color:#6B7280;
}

.form-control:focus,
.form-select:focus{
  border-color:#2563EB;
  box-shadow:none;
}

/* ROOMS */
.room-card{
  background:#FFFFFF;
  border-radius:16px;
  padding:16px;
  margin-bottom:16px;
  box-shadow:0 6px 18px rgba(0,0,0,.08);
  transition:.3s;
}

.room-card:hover{
  transform:translateY(-4px);
}

.room-img{
  width:100%;
  height:140px;
  object-fit:cover;
  border-radius:12px;
}

.badge-available{
  background:#22C55E;
}

.badge-full{
  background:#EF4444;
}

/* IMAGE PREVIEW */
.img-preview-overlay{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.45);
  display:none;
  align-items:center;
  justify-content:center;
  z-index:9999;
}

.img-preview-card{
  background:#FFFFFF;
  border-radius:18px;
  padding:16px;
  max-width:520px;
  width:90%;
  text-align:center;
  position:relative;
}

.img-preview-card img{
  width:100%;
  max-height:320px;
  object-fit:cover;
  border-radius:14px;
  margin-top:10px;
}

.success-text{
  color:#16A34A;
  font-weight:600;
}

.close-btn{
  position:absolute;
  right:16px;
  top:10px;
  font-size:26px;
  cursor:pointer;
}

</style>
</head>

<body>

<div class="container my-5">

<!-- PG HEADER -->
<div class="pg-header mb-4">
  <img src="uploads/pg/<?php echo $pg['Image']; ?>" class="pg-image" id="pgImage">
  <div class="pg-info">
    <div class="pg-title"><?php echo htmlspecialchars($pg['PGName']); ?></div>

    <!-- CLICK TO SHOW MAP -->
    <div class="pg-location" id="pgAddress">
      <?php echo $pg['City']; ?>, <?php echo $pg['State']; ?>
    </div>
<!-- PG rating -->
    <div class="pg-rating">
      <?php for($i=1;$i<=5;$i++){ echo ($i<=$stars)?"★":"☆"; } ?>
      (<?php echo number_format($rating,1); ?>)
    </div>

    <div class="mt-3">
      <?php foreach(explode(",", $pg['Facilities']) as $f){
        echo "<span class='facility-badge'>".htmlspecialchars(trim($f))."</span>";
      } ?>
    </div>
  </div>
</div>

<!-- MAP -->
<div class="map-section" id="mapSection">
  <h5>📍 PG Location & Nearby Places</h5>
  <div id="map"></div>
  <div class="text-muted mt-2">
    🔵 PG &nbsp;&nbsp; 🟢 College &nbsp;&nbsp; 🔴 Hospital
  </div>
</div>

<!-- FILTER -->
<div class="filter-box">
  <div class="row g-3">
    <div class="col-md-3"><input type="number" id="minPrice" class="form-control" placeholder="Min Price"></div>
    <div class="col-md-3"><input type="number" id="maxPrice" class="form-control" placeholder="Max Price"></div>
    <div class="col-md-3">
      <select id="availability" class="form-select">
        <option value="all">All</option>
        <option value="Available">Available</option>
        <option value="Booked">Booked</option>
      </select>
    </div>
    <div class="col-md-3">
      <select id="sortPrice" class="form-select">
        <option value="none">Sort Price</option>
        <option value="low">Low → High</option>
        <option value="high">High → Low</option>
      </select>
    </div>
  </div>
</div>
<!-- available room-->
<h4 class="mb-3">Available Rooms</h4>

<div class="row" id="roomContainer">
<?php while($r = mysqli_fetch_assoc($rooms)){ ?>
<div class="col-md-4 room-wrapper">
  <div class="room-card" data-price="<?php echo $r['Amount']; ?>" data-availability="<?php echo $r['Availability']; ?>">
    <img src="uploads/rooms/<?php echo $r['Image']; ?>" class="room-img">
    <h6 class="mt-2">Room <?php echo $r['RoomNo']; ?></h6>
    <p>₹ <?php echo $r['Amount']; ?> / month</p>

    <span class="badge <?php echo ($r['Availability']=='Available')?'badge-available':'badge-full'; ?>">
      <?php echo $r['Availability']; ?>
    </span>

    <?php if($r['Availability']=='Available'){ ?>
      <form method="get" action="confirm_booking.php" class="mt-2">
        <input type="hidden" name="pgid" value="<?php echo $pgid; ?>">
        <input type="hidden" name="roomid" value="<?php echo $r['RoomId']; ?>">
        <button class="btn btn-sm btn-success w-100">Book Now</button>
      </form>
    <?php } else { ?>
      <button class="btn btn-sm btn-secondary mt-2 w-100" disabled>Not Available</button>
    <?php } ?>
  </div>
</div>
<?php } ?>
</div>

</div>

<!-- IMAGE PREVIEW -->
<div id="imagePreviewOverlay" class="img-preview-overlay">
  <div class="img-preview-card">
    <span class="close-btn" onclick="closeImagePreview()">×</span>
    <div class="success-text">✔ Image Preview</div>
    <img id="previewImage">
  </div>
</div>

<script>
let mapLoaded=false;

/* ICONS */
const pgIcon = L.icon({
  iconUrl:'https://cdn-icons-png.flaticon.com/512/684/684908.png',
  iconSize:[38,38],
  iconAnchor:[19,38],
  popupAnchor:[0,-34]
});
const collegeIcon = L.icon({
  iconUrl:'https://cdn-icons-png.flaticon.com/512/167/167707.png',
  iconSize:[26,26]
});
const hospitalIcon = L.icon({
  iconUrl:'https://cdn-icons-png.flaticon.com/512/2967/2967350.png',
  iconSize:[26,26]
});

/* DISTANCE */
function distanceKm(lat1,lon1,lat2,lon2){
  const R=6371;
  const dLat=(lat2-lat1)*Math.PI/180;
  const dLon=(lon2-lon1)*Math.PI/180;
  const a=Math.sin(dLat/2)**2 +
    Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*
    Math.sin(dLon/2)**2;
  return (R*2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a))).toFixed(2);
}

/* MAP */
pgAddress.onclick=()=>{
  mapSection.style.display=mapSection.style.display==="block"?"none":"block";

  if(!mapLoaded){
    const lat=<?php echo $lat;?>,lng=<?php echo $lng;?>;
    const map=L.map('map').setView([lat,lng],15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);

    /* PG HIGHLIGHT */
    L.marker([lat,lng],{icon:pgIcon})
      .addTo(map)
      .bindPopup("<b><?php echo htmlspecialchars($pg['PGName']); ?></b><br>PG Location")
      .openPopup();

    /* NEARBY PLACES */
    fetch(`https://overpass-api.de/api/interpreter?data=[out:json];
      (node["amenity"="college"](around:2000,${lat},${lng});
       node["amenity"="hospital"](around:2000,${lat},${lng}););out;`)
    .then(res=>res.json())
    .then(data=>{
      data.elements.forEach(p=>{
        const dist=distanceKm(lat,lng,p.lat,p.lon);
        const icon=p.tags.amenity==="hospital"?hospitalIcon:collegeIcon;
        L.marker([p.lat,p.lon],{icon}).addTo(map)
          .bindPopup(`<b>${p.tags.name||p.tags.amenity}</b><br>${p.tags.amenity}<br>📏 ${dist} km`);
      });
    });

    mapLoaded=true;
  }
};

/* FILTER */
["minPrice","maxPrice","availability","sortPrice"].forEach(id=>{
  document.getElementById(id).addEventListener("input",filterRooms);
});
function filterRooms(){
  const min=+minPrice.value||0,max=+maxPrice.value||Infinity;
  const status=availability.value,sort=sortPrice.value;
  let cards=[...document.querySelectorAll(".room-wrapper")];

  cards.forEach(c=>{
    const card=c.querySelector(".room-card");
    const price=+card.dataset.price,avail=card.dataset.availability;
    let show=price>=min&&price<=max;
    if(status!=="all"&&avail!==status)show=false;
    c.style.display=show?"block":"none";
  });

  if(sort!=="none"){
    cards.sort((a,b)=>{
      let pa=+a.querySelector(".room-card").dataset.price;
      let pb=+b.querySelector(".room-card").dataset.price;
      return sort==="low"?pa-pb:pb-pa;
    });
    cards.forEach(c=>roomContainer.appendChild(c));
  }
}

/* IMAGE PREVIEW */
pgImage.onclick=()=>{
  previewImage.src=pgImage.src;
  imagePreviewOverlay.style.display="flex";
};
function closeImagePreview(){imagePreviewOverlay.style.display="none";}
imagePreviewOverlay.onclick=e=>{
  if(e.target===imagePreviewOverlay) closeImagePreview();
};
</script>

</body>
</html>
