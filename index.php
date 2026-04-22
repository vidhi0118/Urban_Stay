<?php
session_start();

// Static Credentials
$cadn = "vidhi";
$cpass = "98765";

if (isset($_POST['s'])) {
    $an = $_POST['an'];
    $password = $_POST['password'];

    if ($an === $cadn && $password === $cpass) {
        $_SESSION['admin_email'] = $an;
        header("location:index1.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | Login</title>
    <style>
        /* 1. Animated Gradient Background */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: linear-gradient(-45deg, #0f2027, #203a43, #2c5364);
            background-size: 400% 400%;
            animation: gradientBG 15s ease infinite;
            overflow: hidden;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        /* 2. Entrance Animation for the Form */
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        marquee {
            width: 80%;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 20px;
        }

        h1 {
            color: #ffffff;
            font-size: 2.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
            animation: fadeInUp 0.8s ease-out;
        }

        /* 3. Modern Glassmorphism Form */
        form {
            padding: 40px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px); /* Blur effect */
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            max-width: 350px;
            width: 100%;
            animation: fadeInUp 1s ease-out;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #ecf0f1;
            font-size: 14px;
            letter-spacing: 1px;
        }

        /* 4. Input Field Hover & Focus Effects */
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: none;
            border-radius: 8px;
            background: rgba(255, 255, 255, 0.8);
            font-size: 16px;
            box-sizing: border-box; /* Ensures padding doesn't break width */
            transition: all 0.3s ease;
            outline: none;
        }

        input[type="text"]:focus, input[type="password"]:focus {
            background: #ffffff;
            transform: scale(1.03);
            box-shadow: 0 0 15px rgba(52, 152, 219, 0.5);
        }

        /* 5. Animated Submit Button */
        input[type="submit"] {
            background: #3498db;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            width: 100%;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            transition: all 0.3s ease;
            margin-top: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        input[type="submit"]:hover {
            background-color: #2980b9;
            letter-spacing: 2px; /* Expands text slightly */
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
        }

        input[type="submit"]:active {
            transform: scale(0.95);
        }

        .error-msg {
            color: #ff7675;
            text-align: center;
            font-weight: bold;
            margin-bottom: 15px;
            animation: shake 0.5s ease;
        }

        @keyframes shake {
            0%, 100% {transform: translateX(0);}
            25% {transform: translateX(-5px);}
            75% {transform: translateX(5px);}
        }
    </style>
</head>
<body>

<marquee behavior="scroll" direction="left" scrollamount="10" style="color:#3498db;">
    Secure Administrator Access Portal — Unauthorized Access Prohibited
</marquee>

<h1>ADMIN LOGIN</h1>

<form method="POST">
    <?php if(isset($error)) echo "<div class='error-msg'>$error</div>"; ?>

    <label>Username</label>
    <input type="text" name="an" placeholder="Enter Admin ID" required />

    <label>Password</label>
    <input type="password" name="password" placeholder="••••••••" required />

    <input type="submit" name="s" value="Secure Login" />
</form>

</body>
</html>