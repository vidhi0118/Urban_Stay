<?php

session_start();
$con=mysqli_connect("localhost","root","","pro1");
// Get booking_id from URL
$bookingId=$_GET['booking_id'];
// Fetch booking + PG + Room details using JOIN
$q=mysqli_query($con,"SELECT b.*,p.PGName,p.City,r.RoomNo
FROM booking b
JOIN pgdetail p ON b.PGId=p.PGId
LEFT JOIN room r ON b.RoomId=r.RoomId
WHERE b.BookingId='$bookingId'");
// Convert result into associative array
$row=mysqli_fetch_assoc($q);

/* PENALTY */

$amount=200;

?>

<!DOCTYPE html>
<html>

<head>

<title>Cancellation Payment</title>

<!-- Bootstrap for styling -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Razorpay payment gateway script -->
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<style>

body{
background:#f5f7fb;
font-family:Segoe UI;
}

.payment-card{
max-width:500px;
margin:auto;
margin-top:80px;
padding:30px;
border-radius:15px;
box-shadow:0 8px 25px rgba(0,0,0,.08);
background:white;
}

.pg-title{
font-size:20px;
font-weight:600;
}

.price{
font-size:28px;
color:#dc3545;
font-weight:700;
}

</style>

</head>

<body>

<div class="payment-card">

<h4 class="mb-4 text-center">Cancel Booking</h4>

<div class="mb-3">

<div class="pg-title">

<?php echo $row['PGName']; ?>

</div>

<div class="text-muted">

<?php echo $row['City']; ?> • Room <?php echo $row['RoomNo']; ?>

</div>

</div>

<hr>

<p class="text-muted">

Cancellation penalty applies according to Urban Stay policy.

</p>

<div class="d-flex justify-content-between align-items-center">

<span>Penalty Amount</span>

<span class="price">₹<?php echo $amount; ?></span>

</div>

<hr>

<button id="payBtn" class="btn btn-danger w-100">

Pay ₹<?php echo $amount; ?> & Cancel Booking

</button>
<!-- Razorpay logo -->
<div class="text-center mt-3">

<img src="https://razorpay.com/assets/razorpay-logo.svg" height="25">

</div>

</div>

<script>
// Razorpay options object
var options = {

key: "rzp_test_SRM3VQEh9bMMhD",

amount: "<?php echo $amount*100 ?>",

currency: "INR",

name: "Urban Stay",

description: "Cancellation Penalty",
// This function runs after successful payment
handler: function (response){
// Redirect to success page with booking_id + payment_id
window.location="cancel_success.php?booking_id=<?php echo $bookingId ?>&payment_id="+response.razorpay_payment_id;

}

};
// Create Razorpay instance
var rzp=new Razorpay(options);
// When button is clicked
document.getElementById('payBtn').onclick=function(e){

rzp.open();

e.preventDefault();

}

</script>

</body>
</html>