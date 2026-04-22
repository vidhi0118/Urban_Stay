
<?php
$con = mysqli_connect("localhost","root","","pro1");
if(!$con){ die("DB error"); }
// SQL query to fetch PG details 
$query = mysqli_query($con,"
SELECT PGId, PGName, City, latitude, longitude
FROM pgdetail
WHERE latitude IS NOT NULL
AND longitude IS NOT NULL
AND IsVerified = 1
");
?>

<!DOCTYPE html>
<html>
<head>

<title>PG Map</title>
<!-- Leaflet CSS for map styling -->
<link rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<style>
/* Page body styling */
body{
margin:0;
font-family:Segoe UI;
background:#f5f7fb;
}
/* Heading style */
h3{
text-align:center;
margin:15px;
}
/* Map container styling */
#map{
height:600px;
width:95%;
margin:auto;
border-radius:12px;
box-shadow:0 10px 25px rgba(0,0,0,.15);
}

</style>

</head>

<body>

<h3>PG Locations Map</h3>

<div id="map"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>
// Create map and set initial view (latitude, longitude, zoom level)
var map = L.map('map').setView([22.5645,72.9289],10);
// Add OpenStreetMap tiles (map background)
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
maxZoom:19
}).addTo(map);

<?php while($row=mysqli_fetch_assoc($query)){ ?>
// Create marker using latitude and longitude from DB
var marker = L.marker([<?= $row['latitude'] ?>, <?= $row['longitude'] ?>]).addTo(map);
// Add popup to marker with PG details
marker.bindPopup(
"<b><?= $row['PGName'] ?></b><br><?= $row['City'] ?><br><a href='pgdetails.php?id=<?= $row['PGId'] ?>'>View PG</a>"
);

<?php } ?>

</script>

</body>
</html>

