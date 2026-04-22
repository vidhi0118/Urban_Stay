<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "pro1");
require 'mailer.php';

if (!isset($_SESSION['otp_email'])) {
    header("Location: login.php");
    exit;
}

$email = $_SESSION['otp_email'];

// Generate new OTP
$otp = rand(100000, 999999);
$expiry = date("Y-m-d H:i:s", time() + 180); // 3 minutes

// Reset OTP + attempts
mysqli_query($con, "
    UPDATE regi 
    SET otp='$otp',
        otp_expiry='$expiry',
        otp_attempts=0
    WHERE Email='$email'
");

// Send email
sendMail(
    $email,
    "Urban Stay Resent OTP",
    "<h2>Your new OTP is:</h2>
     <h1>$otp</h1>
     <p>This OTP is valid for 3 minutes.</p>"
);

// Redirect back to OTP page
echo "<script>
    alert('A new OTP has been sent to your email.');
    window.location='otp_verify_login.php';
</script>";
