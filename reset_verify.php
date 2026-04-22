<?php
session_start();
$con = mysqli_connect("localhost","root","","pro1");

if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit;
}

if (isset($_POST['verify'])) {

    $otp = trim($_POST['otp']);
    $email = $_SESSION['reset_email'];

    $res = mysqli_query($con,"
        SELECT * FROM regi WHERE Email='$email' AND reset_otp='$otp'
    ");

    if (mysqli_num_rows($res)==1) {
        $row = mysqli_fetch_assoc($res);

        if (strtotime($row['reset_otp_expiry']) < time()) {
            echo "<script>alert('OTP expired');</script>";
        } else {
            $_SESSION['allow_reset'] = true;
            header("Location: new_password.php");
            exit;
        }
    } else {
        echo "<script>alert('Invalid OTP');</script>";
    }
}
?>
