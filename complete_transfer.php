<?php
session_start();
$con = mysqli_connect("localhost","root","","pro1");

$bookingId = $_SESSION['transfer_booking_id'];
$newRoomId = $_SESSION['transfer_new_room_id'];

// 1. Find the old room to make it available
$q = mysqli_query($con, "SELECT RoomId FROM booking WHERE BookingId='$bookingId'");
$oldRoomId = mysqli_fetch_assoc($q)['RoomId'];

// 2. Update Room Statuses
mysqli_query($con, "UPDATE room SET Availability='Available' WHERE RoomId='$oldRoomId'");
mysqli_query($con, "UPDATE room SET Availability='Booked' WHERE RoomId='$newRoomId'");

// 3. Move the user to the new room in the booking table
$pgQ = mysqli_query($con, "SELECT PGId FROM room WHERE RoomId='$newRoomId'");
$newPGId = mysqli_fetch_assoc($pgQ)['PGId'];

mysqli_query($con, "UPDATE booking SET RoomId='$newRoomId', PGId='$newPGId' WHERE BookingId='$bookingId'");

// 4. Success!
echo "<script>alert('Transfer Successful!'); window.location.href='user_dashboard.php';</script>";
?>