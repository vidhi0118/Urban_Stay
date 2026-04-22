<?php
session_start();
date_default_timezone_set("Asia/Kolkata");

// Database Connection
$con = mysqli_connect("localhost", "root", "", "pro1");

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['send_otp'])) {
    // Escape input for security
    $email = mysqli_real_escape_string($con, $_POST['email']);

    $check = mysqli_query($con, "SELECT * FROM regi WHERE Email='$email'");
    
    if (mysqli_num_rows($check) != 1) {
        echo "<script>alert('Email not registered');</script>";
    } else {
        // Clear old OTP data
        mysqli_query($con, "UPDATE regi SET reset_otp=NULL, reset_otp_expiry=NULL WHERE Email='$email'");

        // Generate 6-digit OTP
        $otp = strval(rand(100000, 999999));
        $expiry = date("Y-m-d H:i:s", time() + (5 * 60)); // 5 minutes validity

        $update = mysqli_query($con, "
            UPDATE regi 
            SET reset_otp='$otp', 
                reset_otp_expiry='$expiry' 
            WHERE Email='$email'
        ");

        if ($update) {
            $_SESSION['reset_email'] = $email;

            // Send Mail
            require "mailer.php";
            sendMail(
                $email,
                "Password Reset OTP",
                "<h3>Your OTP is <b>$otp</b></h3><p>Valid for 5 minutes</p>"
            );

            header("Location: verify_reset_otp.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #9cbef1 0%, #5f98f3 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        }

        .reset-container {
            background: #ffffff;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            text-align: center; /* Centers the heading and text */
        }

        .reset-container h4 {
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .reset-container p {
            color: #777;
            font-size: 0.9rem;
            margin-bottom: 25px;
        }

        .form-control {
            height: 50px;
            border-radius: 10px;
            text-align: center; /* Centers the text typed by user */
            border: 1px solid #ddd;
            margin-bottom: 20px;
        }

        .form-control:focus {
            box-shadow: 0 0 0 0.25 darkblue;
            border-color: #0d6efd;
        }

        .btn-primary {
            height: 50px;
            border-radius: 10px;
            font-weight: 600;
            background-color: #0d6efd;
            border: none;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
        }

        .back-link {
            display: block;
            margin-top: 20px;
            text-decoration: none;
            color: #0d6efd;
            font-size: 0.85rem;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

<div class="reset-container">
    <h4>Forgot Password</h4>
    <p>Enter your registered email address and we'll send you an OTP to reset your password.</p>
    
    <form method="post">
        <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
        <button type="submit" name="send_otp" class="btn btn-primary w-100">Send OTP</button>
    </form>

    <a href="login.php" class="back-link">Return to Login</a>
</div>

</body>
</html>