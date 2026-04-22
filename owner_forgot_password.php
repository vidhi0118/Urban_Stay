<?php
session_start();
date_default_timezone_set("Asia/Kolkata");

$con = mysqli_connect("localhost","root","","pro1");

if (isset($_POST['send_otp'])) {

$email = $_POST['email'];

$check = mysqli_query($con,"SELECT * FROM owner WHERE Email='$email'");
if (mysqli_num_rows($check) != 1) {
$error = "Email not registered";
} else {

$otp = rand(100000,999999);
$expiry = date("Y-m-d H:i:s", time() + 300);

mysqli_query($con,
"UPDATE owner SET reset_otp='$otp', reset_otp_expiry='$expiry'
WHERE Email='$email'");

$_SESSION['reset_email'] = $email;

require "mailer.php";
sendMail($email,"Reset OTP","Your OTP is $otp");

header("Location: owner_verify_otp.php");
exit;
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Forgot Password</title>
<link rel="stylesheet" href="bootstrap.min.css">

<style>

/* ===== BACKGROUND ===== */
body{
  margin:0;
  font-family:'Segoe UI',sans-serif;
  height:100vh;
  overflow:hidden;
  background: linear-gradient(-45deg, #667eea, #764ba2, #6b73ff, #9f44d3);
  background-size: 400% 400%;
  animation: gradientBG 10s ease infinite;
}

@keyframes gradientBG{
  0%{background-position:0% 50%;}
  50%{background-position:100% 50%;}
  100%{background-position:0% 50%;}
}

/* GLOW */
body::before, body::after{
  content:"";
  position:absolute;
  width:400px;
  height:400px;
  border-radius:50%;
  background:rgba(255,255,255,0.15);
  filter:blur(80px);
  animation:float 8s infinite alternate;
}

body::before{ top:-100px; left:-100px; }
body::after{ bottom:-100px; right:-100px; }

@keyframes float{
  from{transform:translateY(0);}
  to{transform:translateY(-50px);}
}

/* ===== CENTER ===== */
.container-center{
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
}

/* ===== CARD ===== */
.card-box{
  width:380px;
  padding:35px;
  border-radius:20px;
  backdrop-filter:blur(20px);
  background:rgba(255,255,255,0.15);
  box-shadow:0 25px 60px rgba(0,0,0,0.3);
  border:1px solid rgba(255,255,255,0.2);
  animation:fadeIn 0.6s ease;
}

/* TITLE */
.title{
  text-align:center;
  color:white;
  margin-bottom:20px;
}

/* INPUT */
.form-control{
  background:rgba(255,255,255,0.2);
  border:none;
  border-radius:10px;
  color:white;
}

.form-control::placeholder{
  color:#ddd;
}

.form-control:focus{
  background:rgba(255,255,255,0.3);
  box-shadow:0 0 10px rgba(255,255,255,0.3);
}

/* BUTTON */
.btn-primary{
  background:white;
  color:#4f46e5;
  border:none;
  border-radius:10px;
}

.btn-primary:hover{
  transform:scale(1.05);
}

/* LINK */
.back-link{
  text-align:center;
  margin-top:10px;
}

.back-link a{
  color:white;
  text-decoration:none;
}

/* ANIMATION */
@keyframes fadeIn{
  from{opacity:0; transform:translateY(20px);}
  to{opacity:1; transform:translateY(0);}
}

</style>

</head>

<body>

<div class="container-center">

<div class="card-box">

<h4 class="title">Forgot Password</h4>

<?php if(isset($error)){ ?>
<div class="alert alert-danger text-center"><?php echo $error; ?></div>
<?php } ?>

<form method="post">

<input type="email" name="email" class="form-control mb-3" placeholder="Enter registered email" required>

<button name="send_otp" class="btn btn-primary w-100">Send OTP</button>

</form>

<div class="back-link">
<a href="owner_auth.php">← Back to Login</a>
</div>

</div>

</div>

</body>
</html>