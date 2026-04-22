<?php
session_start();
$con=mysqli_connect("localhost","root","","pro1");

$bookingId=intval($_POST['booking_id']);
$newRoomId=intval($_POST['room_id']);

/* Get current room */
$q=mysqli_query($con,"SELECT RoomId FROM booking WHERE BookingId='$bookingId'");
$current=mysqli_fetch_assoc($q)['RoomId'];

/* Set current room Available */
mysqli_query($con,"
UPDATE room SET Availability='Available'
WHERE RoomId='$current'
");

/* Set new room Booked */
mysqli_query($con,"
UPDATE room SET Availability='Booked'
WHERE RoomId='$newRoomId'
");

/* Update booking */
mysqli_query($con,"
UPDATE booking SET RoomId='$newRoomId'
WHERE BookingId='$bookingId'
");

/* Redirect to payment */
header("Location: payment.php?booking_id=$bookingId");
exit();