<?php
session_start();
date_default_timezone_set("Asia/Kolkata");

$con = mysqli_connect("localhost", "root", "", "pro1");

// Redirect if they haven't come from the forgot_password page
if (!isset($_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit;
}

if (isset($_POST['verify'])) {
    // Sanitize input
    $otp   = mysqli_real_escape_string($con, trim($_POST['otp']));
    $email = $_SESSION['reset_email'];
    $now   = date("Y-m-d H:i:s");

    // Check if OTP matches and is not expired
    $res = mysqli_query($con, "
        SELECT * FROM regi 
        WHERE Email='$email' 
        AND BINARY reset_otp='$otp' 
        AND reset_otp_expiry > '$now'
    ");

    if (mysqli_num_rows($res) == 1) {
        $_SESSION['reset_verified'] = true;
        header("Location: reset_password.php");
        exit;
    } else {
        echo "<script>alert('Invalid or expired OTP');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            /* Professional Blue Gradient Background */
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            margin: 0;
        }

        .otp-container {
            background: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 380px;
            text-align: center;
        }

        .otp-container h4 {
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .otp-container p {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 25px;
        }

        .form-control {
            height: 55px;
            border-radius: 10px;
            text-align: center;
            font-size: 1.5rem; /* Larger font for OTP typing */
            letter-spacing: 5px; /* Spaced out numbers */
            border: 2px solid #eee;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #28a745;
            box-shadow: 0 0 0 0.25rem rgba(40, 167, 69, 0.2);
        }

        .btn-success {
            height: 50px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            background-color: #28a745;
            border: none;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-success:hover {
            background-color: #218838;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }

        .resend-text {
            margin-top: 25px;
            font-size: 0.85rem;
            color: #888;
        }

        .resend-text a {
            color: #1e3c72;
            text-decoration: none;
            font-weight: 600;
        }

        .resend-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="otp-container">
    <h4>Verify OTP</h4>
    <p>We've sent a 6-digit code to <br><strong><?php echo $_SESSION['reset_email']; ?></strong></p>
    
    <form method="post">
        <input type="text" name="otp" class="form-control mb-3" 
               placeholder="000000" maxlength="6" pattern="\d{6}" 
               inputmode="numeric" autocomplete="one-time-code" required>
        
        <button type="submit" name="verify" class="btn btn-success w-100">Verify & Proceed</button>
    </form>

    <div class="resend-text">
        Didn't receive the code? <br>
        <a href="forgot_password.php">Try another email</a>
    </div>
</div>

</body>
</html>