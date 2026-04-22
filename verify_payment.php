<?php
session_start();

require('razorpay/Razorpay.php');
use Razorpay\Api\Api;

$keyId = "rzp_test_SRM3VQEh9bMMhD";
$keySecret = "418Ng3Mqv9hu7pAM4OvNJd8V";

$api = new Api($keyId, $keySecret);

$attributes = array(
    'razorpay_order_id' => $_GET['order_id'],
    'razorpay_payment_id' => $_GET['payment_id'],
    'razorpay_signature' => $_GET['signature']
);

try {
    $api->utility->verifyPaymentSignature($attributes);
    $con = mysqli_connect("localhost","root","","pro1");

    $data = $_SESSION['booking_data'];
    $userEmail = $_SESSION['user_email'];
    
    // 1. Prepare Data for Database
    $pgid = $data['pgid'];
    $roomid = $data['roomid'];
    $duration = (int)$data['duration'];
    $movein = $data['movein_date'];
    $bookingDate = date('Y-m-d H:i:s');
    $endDate = date('Y-m-d', strtotime("+$duration months", strtotime($movein)));

    // Fetch Room Rent
    $roomRow = mysqli_fetch_assoc(mysqli_query($con, "SELECT Amount FROM room WHERE RoomId='$roomid'"));
    $totalAmount = $roomRow['Amount'] * $duration;

    // Get UserId
    $userRow = mysqli_fetch_assoc(mysqli_query($con, "SELECT UserId FROM regi WHERE Email='$userEmail'"));
    $userId = $userRow['UserId'];

    // 2. INSERT BOOKING (Fixing the NULL issue)
    $bookingSql = "INSERT INTO booking 
        (UserEmail, PGId, RoomId, MoveInDate, Duration, BookingDate, Status, PaymentMode, TotalAmount, StartDate, EndDate) 
        VALUES 
        ('$userEmail', '$pgid', '$roomid', '$movein', '$duration', '$bookingDate', 'confirmed', 'Razorpay Online', '$totalAmount', '$movein', '$endDate')";
    
    mysqli_query($con, $bookingSql);
    $bookingId = mysqli_insert_id($con);

    // 3. INSERT PAYMENT
    mysqli_query($con, "INSERT INTO payment (BookingId, UserId, PGId, RoomId, PaymentMethod, Amount, PaymentStatus, RazorpayPaymentId) 
        VALUES ('$bookingId', '$userId', '$pgid', '$roomid', 'Razorpay', '$totalAmount', 'Success', '".$_GET['payment_id']."')");

    // 4. UPDATE ROOM
    mysqli_query($con, "UPDATE room SET Availability='Booked' WHERE RoomId='$roomid'");

    // Redirect to success page and pass the ID for the PDF
    header("Location: payment_success.php?booking_id=$bookingId");
    exit();

} catch(\Razorpay\Api\Errors\SignatureVerificationError $e) {
    header("Location: payment_fail.php");
    exit();
}
?>