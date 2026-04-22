<?php

session_start();
require "mailer.php";

$con=mysqli_connect("localhost","root","","pro1");

$bookingId=$_GET['booking_id'];
$paymentId=$_GET['payment_id'];

$q=mysqli_query($con,"SELECT * FROM booking WHERE BookingId='$bookingId'");
$data=mysqli_fetch_assoc($q);

$userId=$data['UserId'];
$pgId=$data['PGId'];
$roomId=$data['RoomId'];

$amount=1000;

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

/* EXTEND STAY */

mysqli_query($con,"UPDATE booking
SET EndDate=DATE_ADD(EndDate,INTERVAL 30 DAY)
WHERE BookingId='$bookingId'
");

/* EMAIL */

$userEmail=$_SESSION['user_email'];

$message="
<h3>Stay Renewed</h3>
Booking ID: $bookingId <br>
Amount Paid: ₹$amount
";

sendMail($userEmail,"Stay Renewed",$message);

header("Location:user_dashboard.php");

?>