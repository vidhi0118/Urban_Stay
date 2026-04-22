<?php
// Start session to store user data after login
session_start();

// Connect to MySQL database (server, username, password, database name)
$con = mysqli_connect("localhost", "root", "", "pro1");

// Check if database connection failed
if (!$con) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Check if login button is clicked
if (isset($_POST['login'])) {

    // Get email from form and prevent SQL injection
    $email = mysqli_real_escape_string($con, $_POST['email']);

    // Encrypt password using md5 (NOTE: not secure for real projects)
    $password = md5($_POST['password']);

    // Query to check if user exists with given email and password
    $res = mysqli_query($con, "
        SELECT * FROM regi 
        WHERE Email='$email' AND Password='$password'
    ");

    // Check if exactly one user found
    if (mysqli_num_rows($res) === 1) {

        // Fetch user data as associative array
        $user = mysqli_fetch_assoc($res);

        // ❌ If account is not approved by admin
        if ($user['Status'] !== 'approved') {
            echo "<script>alert('Your account is not approved by admin yet.');</script>";
        } 
        else {

            //  Store user data in session variables
            $_SESSION['user_email'] = $user['Email']; // user email
            $_SESSION['user_name']  = $user['Name'];  // user name
            $_SESSION['user_photo'] = $user['Photo']; // profile image

            // Redirect user to home page after login
            header("Location: index.php");

            // Stop further execution
            exit;
        }

    } else {
        // If login fails (wrong email or password)
        echo "<script>alert('Invalid Email or Password');</script>";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Urban Stay Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', Tahoma, sans-serif;
            background: linear-gradient(135deg, #a8f0ff, #d4f0ff);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-card {
            background: #fff;
            padding: 40px 30px;
            border-radius: 18px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            max-width: 400px;
            width: 100%;
            text-align: center;
            transition: transform .3s ease;
        }

        .login-card:hover {
            transform: translateY(-6px);
        }

        .login-card h2 {
            margin-bottom: 25px;
            color: #6c63ff;
            font-weight: bold;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
            text-align: left;
        }

        .form-control {
            border-radius: 8px;
            padding: 10px;
            transition: all .3s ease;
        }

        .form-control:focus {
            border-color: #6c63ff;
            box-shadow: 0 0 8px rgba(108,99,255,.4);
        }

        .btn-login {
            background: linear-gradient(135deg, #6c63ff, #8e79ff);
            color: white;
            border: none;
            padding: 12px 0;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            width: 100%;
            transition: all .3s ease;
        }

        .btn-login:hover {
            background: linear-gradient(135deg, #8e79ff, #6c63ff);
            transform: translateY(-2px);
        }

        .login-footer {
            margin-top: 15px;
            font-size: 14px;
            color: #777;
        }

        .login-footer a {
            color: #6c63ff;
            font-weight: bold;
            text-decoration: none;
        }

        .login-footer a:hover {
            text-decoration: underline;
        }

        .toggle-eye {
            position: absolute;
            right: 12px;
            top: 38px;
            cursor: pointer;
        }

        .input-wrapper {
            position: relative;
        }
    </style>
</head>

<body>

<!-- Login card -->
<div class="login-card">
    <h2>Login</h2>

    <!-- Form starts -->
    <form method="POST">

        <!-- Email input -->
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>

        <!-- Password input with toggle -->
        <div class="mb-3 input-wrapper">
            <label>Password</label>

            <!-- Password field -->
            <input type="password" name="password" id="password" class="form-control" required>

            <!-- Eye icon -->
            <span class="toggle-eye" onclick="togglePassword()">👁</span>
        </div>

        <!-- Login button -->
        <button type="submit" name="login" class="btn-login">
            Login
        </button>

        <!-- Register link -->
        <div class="login-footer">
            Don’t have an account?
            <a href="registration.php">Register here</a>
        </div>

        <!-- Forgot password -->
        <div class="login-footer">
            <a href="forgot_password.php">Forgot Password?</a>
        </div>

    </form>
</div>

<script>
function togglePassword(){
    const field = document.getElementById("password");
    field.type = field.type === "password" ? "text" : "password";
}
</script>

</body>
</html>
