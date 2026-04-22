<?php

$con=mysqli_connect("localhost","root","","pro1");

$bookingId=$_GET['booking_id'];

$q=mysqli_query($con,"SELECT * FROM booking WHERE BookingId='$bookingId'");
$row=mysqli_fetch_assoc($q);

$amount=1000; // monthly rent example

?>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>

<button id="payBtn">Renew Stay</button>

<script>

var options={

key:"rzp_test_SRM3VQEh9bMMhD",

amount:"<?php echo $amount*100 ?>",

currency:"INR",

name:"Urban Stay",

description:"Renew Stay",

handler:function(response){

window.location="renew_success.php?booking_id=<?php echo $bookingId ?>&payment_id="+response.razorpay_payment_id;

}

};

var rzp=new Razorpay(options);

document.getElementById('payBtn').onclick=function(e){

rzp.open();

e.preventDefault();

}

</script>