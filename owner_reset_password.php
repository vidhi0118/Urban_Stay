<?php
session_start();
$con = mysqli_connect("localhost","root","","pro1");

if(!isset($_SESSION['reset_email'])){
header("Location: owner_forgot_password.php");
exit();
}

$email = $_SESSION['reset_email'];

if(isset($_POST['reset'])){

$pass = $_POST['password'];
$confirm = $_POST['confirm'];

if($pass !== $confirm){
$error = "Passwords do not match";
}else{

$hashed = md5($pass);

mysqli_query($con,
"UPDATE owner 
 SET Password='$hashed',
 reset_otp=NULL,
 reset_otp_expiry=NULL
 WHERE Email='$email'");

unset($_SESSION['reset_email']);

/* 🔥 REDIRECT AFTER SUCCESS */
header("Location: owner_auth.php?reset=success");
exit();
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Reset Password</title>
<link rel="stylesheet" href="bootstrap.min.css">

<style>

/* SAME BG */
body{
height:100vh;
background: linear-gradient(-45deg,#667eea,#764ba2,#6b73ff,#9f44d3);
background-size:400% 400%;
animation:gradientBG 10s ease infinite;
font-family:'Segoe UI';
}

@keyframes gradientBG{
0%{background-position:0% 50%;}
50%{background-position:100% 50%;}
100%{background-position:0% 50%;}
}

/* CENTER */
.center{
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

/* CARD */
.card-box{
width:380px;
padding:35px;
border-radius:20px;
background:rgba(255,255,255,0.15);
backdrop-filter:blur(20px);
box-shadow:0 25px 60px rgba(0,0,0,0.3);
color:white;
}

/* INPUT */
.form-control{
background:rgba(255,255,255,0.2);
border:none;
color:white;
}

.form-control::placeholder{color:#ddd;}

</style>
</head>

<body>

<div class="center">
<div class="card-box">

<h4 class="text-center mb-3">Reset Password</h4>

<?php if(isset($error)){ ?>
<div class="alert alert-danger text-center"><?php echo $error; ?></div>
<?php } ?>

<form method="post">

<input type="password" name="password" class="form-control mb-3" placeholder="New Password" required>

<input type="password" name="confirm" class="form-control mb-3" placeholder="Confirm Password" required>

<button name="reset" class="btn btn-light w-100">Reset Password</button>

</form>

</div>
</div>

</body>
</html>