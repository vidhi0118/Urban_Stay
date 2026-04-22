<?php
session_start();
date_default_timezone_set("Asia/Kolkata");

$con = mysqli_connect("localhost", "root", "", "pro1");

// Security check: ensure user actually verified their OTP
if (!isset($_SESSION['reset_verified'], $_SESSION['reset_email'])) {
    header("Location: forgot_password.php");
    exit;
}

if (isset($_POST['reset'])) {
    // Sanitize and Hash (Note: MD5 is used here per your original code, but password_hash is better for production)
    $pw  = mysqli_real_escape_string($con, md5($_POST['pw']));
    $cpw = mysqli_real_escape_string($con, md5($_POST['cpw']));

    if ($_POST['pw'] != $_POST['cpw']) {
        echo "<script>alert('Passwords do not match');</script>";
    } else {
        $email = $_SESSION['reset_email'];

        // Update password and wipe OTP data
        $update = mysqli_query($con, "
            UPDATE regi 
            SET Password='$pw', 
                reset_otp=NULL, 
                reset_otp_expiry=NULL 
            WHERE Email='$email'
        ");

        if ($update) {
            session_destroy();
            echo "<script>alert('Password reset successful! Please login.'); window.location='login.php';</script>";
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
    <title>Create New Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            /* Distinct Deep Indigo Gradient */
            background: linear-gradient(135deg, #3f2b96 0%, #a8c0ff 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
        }

        .reset-box {
            background: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .reset-box h4 {
            font-weight: 800;
            color: #2d3436;
            margin-bottom: 10px;
        }

        .reset-box p {
            color: #636e72;
            font-size: 0.9rem;
            margin-bottom: 25px;
        }

        .form-control {
            height: 50px;
            border-radius: 12px;
            border: 2px solid #f1f3f5;
            padding-left: 20px;
            margin-bottom: 15px;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: #3f2b96;
            box-shadow: 0 0 0 0.25rem rgba(63, 43, 150, 0.1);
        }

        .btn-reset {
            height: 50px;
            border-radius: 12px;
            background: #3f2b96;
            border: none;
            color: white;
            font-weight: 600;
            font-size: 1rem;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-reset:hover {
            background: #2d1e6b;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(63, 43, 150, 0.3);
        }

        /* Responsive adjustments */
        @media (max-width: 480px) {
            .reset-box {
                margin: 20px;
                padding: 30px;
            }
        }
    </style>
</head>
<body>

<div class="reset-box">
    <div style="font-size: 40px; margin-bottom: 10px;">🛡️</div>
    <h4>New Password</h4>
    <p>Please enter a strong password that you don't use elsewhere.</p>

    <form method="post">
        <input type="password" name="pw" class="form-control" placeholder="New password" required>
        <input type="password" name="cpw" class="form-control" placeholder="Confirm new password" required>
        
        <button type="submit" name="reset" class="btn btn-reset w-100">Update Password</button>
    </form>
</div>

</body>
</html>