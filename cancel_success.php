<?php

session_start();
require "mailer.php";

$con = mysqli_connect("localhost","root","","pro1");

if(!$con){
    die("Database connection failed");
}

/* GET DATA FROM RAZORPAY */

$bookingId = $_GET['booking_id'] ?? '';
$paymentId = $_GET['payment_id'] ?? '';

if(!$bookingId || !$paymentId){
    die("Invalid request");
}

/* FETCH BOOKING */

$q = mysqli_query($con,"SELECT * FROM booking WHERE BookingId='$bookingId'");

if(mysqli_num_rows($q) == 0){
    die("Booking not found");
}

$data = mysqli_fetch_assoc($q);

$userId = $data['UserId'];
$pgId   = $data['PGId'];
$roomId = $data['RoomId'];

$amount = 200;

/* SAVE PAYMENT */

mysqli_query($con,"INSERT INTO payment
(
RazorpayPaymentId,
BookingId,
UserId,
PGId,
RoomId,
PaymentMethod,
Amount,
PaymentStatus
)

VALUES
(
'$paymentId',
'$bookingId',
'$userId',
'$pgId',
'$roomId',
'UPI',
'$amount',
'Success'
)
");

/* UPDATE BOOKING STATUS */

mysqli_query($con,"UPDATE booking 
SET Status='Cancelled'
WHERE BookingId='$bookingId'");

/* SEND EMAIL */

$userEmail = $_SESSION['user_email'];

$message = "

<h2>Urban Stay</h2>

<p>Your booking has been cancelled successfully.</p>

<b>Booking ID:</b> $bookingId <br>
<b>Penalty Paid:</b> ₹$amount <br>
<b>Status:</b> Cancelled <br><br>

Thank you for using Urban Stay.

";

sendMail($userEmail,"Urban Stay - Booking Cancelled",$message);

/* REDIRECT TO DASHBOARD */

echo "<script>
alert('Booking cancelled successfully');
window.location='user_dashboard.php';
</script>";

exit();

?>