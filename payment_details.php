<?php

$con=mysqli_connect("localhost","root","","pro1");

$bookingId=$_GET['booking_id'];

$q=mysqli_query($con,"
SELECT * FROM payment 
WHERE BookingId='$bookingId'
ORDER BY PaymentDate DESC
");

?>

<!DOCTYPE html>
<html>

<head>

<title>Payment Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body style="background:#f5f7fb">

<div class="container mt-5">

<h3>Payment Details</h3>

<table class="table table-bordered mt-4">

<tr>
<th>Payment ID</th>
<th>Amount</th>
<th>Status</th>
<th>Date</th>
</tr>

<?php while($row=mysqli_fetch_assoc($q)){ ?>

<tr>

<td><?= $row['RazorpayPaymentId'] ?></td>
<td>₹<?= $row['Amount'] ?></td>
<td><?= $row['PaymentStatus'] ?></td>
<td><?= $row['PaymentDate'] ?></td>

</tr>

<?php } ?>

</table>

<a href="user_dashboard.php" class="btn btn-primary">Back</a>

</div>

</body>

</html>