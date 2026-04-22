<?php
session_start();

if (!isset($_SESSION['user_email'])) {
  header("Location: login.php");
  exit();
}

require('razorpay/Razorpay.php');
use Razorpay\Api\Api;

$keyId = "rzp_test_SRM3VQEh9bMMhD";
$keySecret = "418Ng3Mqv9hu7pAM4OvNJd8V";

$api = new Api($keyId, $keySecret);

$con = mysqli_connect("localhost","root","","pro1");

$pgid = $_POST['pgid'];
$roomid = $_POST['roomid'];
$movein = $_POST['movein_date'];
$duration = $_POST['duration'];

$room = mysqli_fetch_assoc(mysqli_query($con,"
SELECT * FROM room WHERE RoomId='$roomid'
"));

$amount = $room['Amount'] * $duration;

$_SESSION['booking_data'] = $_POST;

$order = $api->order->create([
    'receipt' => 'ORD_' . rand(1000,9999),
    'amount' => $amount * 100,
    'currency' => 'INR'
]);

$_SESSION['razorpay_order_id'] = $order['id'];
?>

<!DOCTYPE html>
<html>
<head>
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>

<script>
var options = {
    "key": "<?php echo $keyId; ?>",
    "amount": "<?php echo $amount * 100; ?>",
    "currency": "INR",
    "name": "Urban Stay",
    "description": "Room Booking Payment",
    "order_id": "<?php echo $order['id']; ?>",
    "handler": function (response){
        window.location.href = "verify_payment.php?payment_id="
        + response.razorpay_payment_id
        + "&order_id=" + response.razorpay_order_id
        + "&signature=" + response.razorpay_signature;
    }
};

var rzp = new Razorpay(options);
rzp.open();
</script>

</body>
</html>