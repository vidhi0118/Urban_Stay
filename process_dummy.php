<?php
session_start();
$con = mysqli_connect("localhost","root","","project");

if (!isset($_SESSION['booking_data'])) {
    header("Location: index.php");
    exit();
}

$booking = $_SESSION['booking_data'];
$result = $_POST['result'] ?? 'fail';

$pgid   = $booking['pgid'];
$roomno = $booking['roomno'];
$name   = $booking['name'];
$mobile = $booking['mobile'];
$email  = $booking['email'];
$date   = $booking['date'];
$method = $booking['payment_method'];

if ($result === 'success') {
    $status = 'Confirmed';
    $payment_status = 'Paid';
    $msg = "✅ Payment successful, booking confirmed.";
} else {
    $status = 'Pending';
    $payment_status = 'Failed';
    $msg = "❌ Payment failed, booking saved as pending.";
}

$sql = "INSERT INTO booking (PGId, RoomNo, Name, MobileNo, Email, BookingDate, PaymentMethod, PaymentStatus, Status) 
        VALUES ('$pgid','$roomno','$name','$mobile','$email','$date','$method','$payment_status','$status')";
mysqli_query($con, $sql);

unset($_SESSION['booking_data']);
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="bootstrap.min.css"></head>
<body class="p-4">
  <div class="container">
    <div class="alert <?php echo $result==='success'?'alert-success':'alert-danger'; ?>">
      <?php echo $msg; ?>
    </div>
    <a href="index.php" class="btn btn-primary">Back to Home</a>
  </div>
</body>
</html>
