<?php
session_start();
$con = mysqli_connect("localhost","root","","pro1");

if (!isset($_SESSION['allow_reset'])) {
    header("Location: login.php");
    exit;
}

if (isset($_POST['save'])) {
    $pass = md5($_POST['password']);
    $email = $_SESSION['reset_email'];

    mysqli_query($con,"
        UPDATE regi 
        SET Password='$pass',
            reset_otp=NULL,
            reset_otp_expiry=NULL
        WHERE Email='$email'
    ");

    session_destroy();
    echo "<script>alert('Password updated successfully'); window.location='login.php';</script>";
}
?>
