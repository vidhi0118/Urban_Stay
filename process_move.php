<?php
session_start();
// 1. Capture the data from the 'Move PG' form
$_SESSION['transfer_booking_id'] = $_POST['booking_id'];
$_SESSION['transfer_new_room_id'] = $_POST['room_id'];

// 2. Send the user to the payment page
header("Location: payment.php");
exit();
?>