<?php
session_start();
$con = mysqli_connect("localhost","root","","pro1");

if(!isset($_SESSION['reset_email'])){
header("Location: owner_forgot_password.php");
exit();
}

$email = $_SESSION['reset_email'];

if(isset($_POST['verify'])){

$otp = $_POST['otp'];

$q = mysqli_query($con,
"SELECT * FROM owner 
 WHERE Email='$email' 
 AND reset_otp='$otp' 
 AND reset_otp_expiry >= NOW()");

if(mysqli_num_rows($q)==1){
header("Location: owner_reset_password.php");
exit();
}else{
$error = "Invalid or expired OTP";
}
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Verify OTP</title>
<link rel="stylesheet" href="bootstrap.min.css">

<style>

/* SAME BACKGROUND */
body{
  margin:0;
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
text-align:center;
letter-spacing:8px;
font-size:20px;
}

.form-control::placeholder{color:#ddd;}

/* BUTTON */
.btn{
border-radius:10px;
}

</style>
</head>

<body>

<div class="center">
<div class="card-box">

<h4 class="text-center mb-3">Verify OTP</h4>

<?php if(isset($error)){ ?>
<div class="alert alert-danger text-center"><?php echo $error; ?></div>
<?php } ?>

<form method="post">

<input type="text" name="otp" maxlength="6"
class="form-control mb-3"
placeholder="------" required>

<button name="verify" class="btn btn-light w-100">Verify OTP</button>

</form>

</div>
</div>

</body>
</html>