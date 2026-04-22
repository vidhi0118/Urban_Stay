<?php
session_start();
require('razorpay/Razorpay.php'); // Ensure this path is correct!
use Razorpay\Api\Api;

$con = mysqli_connect("localhost","root","","pro1");

// 1. Get the data we saved in the session
$newRoomId = $_SESSION['transfer_new_room_id'];
$bookingId = $_SESSION['transfer_booking_id'];

// 2. Fetch the price of the NEW room
$room = mysqli_fetch_assoc(mysqli_query($con, "SELECT Amount FROM room WHERE RoomId='$newRoomId'"));
$amount = $room['Amount']; 

// 3. Razorpay Keys
$keyId = "rzp_test_SRM3VQEh9bMMhD"; 
$keySecret = "418Ng3Mqv9hu7pAM4OvNJd8V";

$api = new Api($keyId, $keySecret);

// 4. Create the Razorpay Order
$order = $api->order->create([
    'receipt' => 'MOVE_' . $bookingId,
    'amount' => $amount * 100, // Razorpay uses paise
    'currency' => 'INR'
]);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pay to Move PG</title>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</head>
<body>
    <script>
    var options = {
        "key": "<?php echo $keyId; ?>",
        "amount": "<?php echo $amount * 100; ?>",
        "currency": "INR",
        "name": "Urban Stay",
        "description": "Room Transfer Payment",
        "order_id": "<?php echo $order['id']; ?>",
        "handler": function (response){
            // If payment is successful, go to the final update script
            window.location.href = "complete_transfer.php?payment_id=" + response.razorpay_payment_id;
        }
    };
    var rzp = new Razorpay(options);
    rzp.open(); // This opens the popup automatically
    </script>
</body>
</html>