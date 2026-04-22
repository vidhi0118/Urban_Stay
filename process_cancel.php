<?php
session_start();
require_once "mailer.php";

$con = mysqli_connect("localhost","root","","pro1");
if (!$con) die("DB Error");

$bookingId = $_POST['booking_id'];
$email = $_SESSION['user_email'];

/* FETCH BOOKING */
$bQ = mysqli_query($con,"
SELECT * FROM booking 
WHERE BookingId='$bookingId' AND UserEmail='$email'
");
$booking = mysqli_fetch_assoc($bQ);

if (!$booking || $booking['Status'] == 'Cancelled') {
    die("Invalid request");
}

/* REFUND CALCULATION */
$movein = new DateTime($booking['MoveInDate']);
$today  = new DateTime();
$days   = $today->diff($movein)->days;

if ($days >= 7) {
    $refundPercent = 100;
} elseif ($days >= 3) {
    $refundPercent = 50;
} else {
    $refundPercent = 0;
}

$refundAmount = ($booking['TotalAmount'] * $refundPercent) / 100;

/* UPDATE BOOKING */
mysqli_query($con,"
UPDATE booking 
SET Status='Cancelled'
WHERE BookingId='$bookingId'
");

/* FREE ROOM */
mysqli_query($con,"
UPDATE room SET Availability='Available'
WHERE RoomId='{$booking['RoomId']}'
");

/* SAVE REFUND */
mysqli_query($con,"
INSERT INTO refunds
(BookingId, RefundAmount, RefundDate, RefundStatus)
VALUES
('$bookingId','$refundAmount',NOW(),'Initiated')
");

/* SEND EMAIL */
$subject = "Urban Stay – Booking Cancelled & Refund";

$message = "
<h3>Booking Cancelled</h3>
<p>Your booking ID <b>$bookingId</b> has been cancelled.</p>

<p>
<b>Refund Amount:</b> ₹ $refundAmount <br>
<b>Refund Status:</b> Initiated
</p>

<p>
Refund will be processed within 3–5 working days.
</p>

<p>– Urban Stay Team</p>
";

sendMail($email, $subject, $message);

header("Location: cancel_success.php?refund=$refundAmount");
