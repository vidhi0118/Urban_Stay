<?php
$con = mysqli_connect("localhost","root","","pro1");

$id = intval($_GET['booking_id']);

$q = mysqli_query($con,"
SELECT b.BookingDate,b.Status,p.PGName,p.Address,p.City
FROM booking b
JOIN pgdetail p ON b.PGId=p.PGId
WHERE b.BookingId='$id'
");

$row = mysqli_fetch_assoc($q);
?>
<!DOCTYPE html>
<html>
<head>
<title>Booking Receipt</title>
<style>
body{font-family:Arial;padding:30px;}
.box{border:1px solid #ccc;padding:20px;max-width:600px;margin:auto;}
</style>
</head>
<body onload="window.print()">

<div class="box">
<h2>Urban Stay – Booking Receipt</h2>
<hr>
<p><b>PG:</b> <?= $row['PGName'] ?></p>
<p><b>Address:</b> <?= $row['Address'] ?>, <?= $row['City'] ?></p>
<p><b>Booking Date:</b> <?= date('d M Y, h:i A',strtotime($row['BookingDate'])) ?></p>
<p><b>Status:</b> <?= ucfirst($row['Status']) ?></p>
</div>

</body>
</html>
