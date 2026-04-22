<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "pro1");

if (!$con) {
  die("Database connection failed");
}

$error = "";
$success = "";
$activeTab = "login";

/* ================= REGISTER ================= */
if (isset($_POST['register'])) {

  $activeTab = "register";

  $name   = $_POST['name'];
  $email  = $_POST['email'];
  $mobile = $_POST['mobile'];
  $pass   = $_POST['password'];
  $repass = $_POST['repassword'];

  if ($pass !== $repass) {
    $error = "Passwords do not match";
  } else {

    $password = md5($pass);

    $photo   = $_FILES['photo']['name'];
    $idproof = $_FILES['idproof']['name'];

    $photo_tmp   = $_FILES['photo']['tmp_name'];
    $idproof_tmp = $_FILES['idproof']['tmp_name'];

    $check = mysqli_query($con, "SELECT * FROM owner WHERE Email='$email'");
    if (mysqli_num_rows($check) > 0) {
      $error = "Email already registered";
    } else {

      move_uploaded_file($photo_tmp, "uploads/owner/" . $photo);
      move_uploaded_file($idproof_tmp, "uploads/owner/" . $idproof);

      mysqli_query($con, "
        INSERT INTO owner 
        (Name, Email, MobileNo, Password, Photo, IdProof, Status)
        VALUES
        ('$name','$email','$mobile','$password','$photo','$idproof','pending')
      ");

      $success = "Registration successful! Wait for admin approval.";
      $activeTab = "login";
    }
  }
}

/* ================= LOGIN ================= */
if (isset($_POST['login'])) {

  $activeTab = "login";

  $email = $_POST['email'];
  $password = md5($_POST['password']);

  $query = mysqli_query($con, "
    SELECT * FROM owner 
    WHERE Email='$email' AND Password='$password'
  ");

  if (mysqli_num_rows($query) == 1) {

    $row = mysqli_fetch_assoc($query);

    if ($row['Status'] == 'approved') {

      $_SESSION['owner_id']    = $row['OwnerId'];
      $_SESSION['owner_name']  = $row['Name'];
      $_SESSION['owner_email'] = $row['Email'];

      header("Location: owner_dashboard.php");
      exit();

    } else {
      $error = "Your account is not approved by admin yet";
    }

  } else {
    $error = "Invalid Email or Password";
  }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Owner Authentication | Urban Stay</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* ===== BACKGROUND ===== */
/* ===== PREMIUM GRADIENT BACKGROUND ===== */
body{
  margin:0;
  font-family:'Segoe UI',sans-serif;
  height:100vh;
  overflow:hidden;

  background: linear-gradient(-45deg, #667eea, #764ba2, #6b73ff, #9f44d3);
  background-size: 400% 400%;
  animation: gradientBG 10s ease infinite;
}

/* Smooth moving gradient */
@keyframes gradientBG{
  0%{background-position:0% 50%;}
  50%{background-position:100% 50%;}
  100%{background-position:0% 50%;}
}

/* Animated circles */
body::before, body::after{
  content:"";
  position:absolute;
  width:300px;
  height:300px;
  border-radius:50%;
  background:rgba(255,255,255,0.1);
  animation:float 6s infinite alternate;
}

body::before{
  top:10%;
  left:10%;
}

body::after{
  bottom:10%;
  right:10%;
}

@keyframes float{
  from{transform:translateY(0);}
  to{transform:translateY(-40px);}
}

/* ===== CENTER ===== */
.auth-container{
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
}

/* ===== GLASS CARD ===== */
.auth-card{
  width:400px;
  padding:35px;
  border-radius:20px;
  backdrop-filter:blur(20px);
  background:rgba(255,255,255,0.15);
  box-shadow:0 25px 60px rgba(0,0,0,0.3);
  border:1px solid rgba(255,255,255,0.2);
  animation:fadeIn 0.6s ease;
}

/* ===== TITLE ===== */
.auth-title{
  text-align:center;
  color:white;
  margin-bottom:20px;
  font-weight:600;
}

/* ===== TABS ===== */
.nav-tabs{
  border:none;
  justify-content:center;
}

.nav-tabs .nav-link{
  border:none;
  color:white;
  font-weight:600;
  margin:0 5px;
  padding:8px 15px;
  border-radius:8px;
  transition:0.3s;
}

.nav-tabs .nav-link.active{
  background:white;
  color:#4f46e5;
}

/* ===== INPUT ===== */
.form-control{
  border-radius:10px;
  border:none;
  padding:10px;
  background:rgba(255,255,255,0.2);
  color:white;
}

.form-control::placeholder{
  color:#ddd;
}

.form-control:focus{
  background:rgba(255,255,255,0.3);
  box-shadow:0 0 10px rgba(255,255,255,0.3);
}

/* ===== BUTTON ===== */
.btn{
  border-radius:10px;
  font-weight:600;
  transition:0.3s;
}

.btn-primary{
  background:white;
  color:#4f46e5;
  border:none;
}

.btn-primary:hover{
  transform:scale(1.05);
  background:#e0e7ff;
}

/* REGISTER BUTTON */
.btn-success{
  background:#22c55e;
  border:none;
}

.btn-success:hover{
  transform:scale(1.05);
  background:#16a34a;
}

/* ===== LINK ===== */
.auth-link{
  text-align:right;
  margin-top:10px;
}

.auth-link a{
  color:white;
  text-decoration:none;
  font-size:14px;
}

.auth-link a:hover{
  text-decoration:underline;
}

/* ===== ICON ===== */
.toggle-eye{
  position:absolute;
  right:12px;
  top:8px;
  cursor:pointer;
  color:white;
}

/* ===== ANIMATION ===== */
@keyframes fadeIn{
  from{opacity:0; transform:translateY(20px);}
  to{opacity:1; transform:translateY(0);}
}
</style>
</head>

<body>

<div class="auth-container">

<div class="auth-card">

<h3 class="auth-title">PG Owner Panel</h3>

<?php if ($error != "") { ?>
<div class="alert alert-danger text-center"><?= $error ?></div>
<?php } ?>

<?php if ($success != "") { ?>
<div class="alert alert-success text-center"><?= $success ?></div>
<?php } ?>
<?php if(isset($_GET['reset'])){ ?>
<div class="alert alert-success text-center">
Password reset successfully! Please login.
</div>
<?php } ?>
<!-- TABS -->
<ul class="nav nav-tabs mb-3">
<li class="nav-item">
<button class="nav-link <?= ($activeTab=='login')?'active':'' ?>" data-bs-toggle="tab" data-bs-target="#loginTab">
Login
</button>
</li>
<li class="nav-item">
<button class="nav-link <?= ($activeTab=='register')?'active':'' ?>" data-bs-toggle="tab" data-bs-target="#registerTab">
Register
</button>
</li>
</ul>

<div class="tab-content">

<!-- ================= LOGIN ================= -->
<div class="tab-pane fade <?= ($activeTab=='login')?'show active':'' ?>" id="loginTab">

<form method="post">

<input type="email" name="email" class="form-control mb-3" placeholder="Email" required>

<input type="password" name="password" class="form-control mb-3" placeholder="Password" required>

<button name="login" class="btn btn-primary w-100">Login</button>

<div class="auth-link">
<a href="owner_forgot_password.php">Forgot Password?</a>
</div>

</form>
</div>

<!-- ================= REGISTER ================= -->
<div class="tab-pane fade <?= ($activeTab=='register')?'show active':'' ?>" id="registerTab">

<form method="post" enctype="multipart/form-data">

<input type="text" name="name" class="form-control mb-2" placeholder="Owner Name" required>

<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>

<input type="text" name="mobile" class="form-control mb-2" placeholder="Mobile No" maxlength="10" required>

<div class="position-relative mb-2">
<input type="password" name="password" id="password" class="form-control" placeholder="Password" required>
<span class="toggle-eye" onclick="togglePassword('password', this)">👁</span>
</div>

<div class="position-relative mb-2">
<input type="password" name="repassword" id="repassword" class="form-control" placeholder="Confirm Password" required>
<span class="toggle-eye" onclick="togglePassword('repassword', this)">👁</span>
</div>

<input type="file" name="photo" class="form-control mb-2" required>
<input type="file" name="idproof" class="form-control mb-3" required>

<button name="register" class="btn btn-success w-100">Register</button>

</form>

</div>

</div>

</div>
</div>

</body>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

const nameInput = document.getElementById("name");
const mobileInput = document.getElementById("mobile");
const passwordInput = document.getElementById("password");
const repasswordInput = document.getElementById("repassword");
const form = document.querySelector("#registerTab form");

/* NAME validation */
nameInput?.addEventListener("keypress", function (e) {
if (!/[a-zA-Z\s]/.test(e.key)) e.preventDefault();
});

/* MOBILE validation */
mobileInput?.addEventListener("keypress", function (e) {
if (!/[0-9]/.test(e.key)) e.preventDefault();
});

mobileInput?.addEventListener("input", function () {
this.value = this.value.slice(0, 10);
});

/* PASSWORD STRENGTH */
window.checkPasswordStrength = function () {
const pass = passwordInput.value;
const msg = document.getElementById("passwordMsg");

const hasLetter = /[a-zA-Z]/.test(pass);
const hasDigit = /\d/.test(pass);
const hasSpecial = /[@$!%*?&#]/.test(pass);

if (pass.length < 6) {
msg.textContent = "Password must be at least 6 characters";
msg.style.color = "red";
}
else if (hasDigit && !hasLetter && !hasSpecial) {
msg.textContent = "Weak Password";
msg.style.color = "red";
}
else if (hasDigit && hasLetter && !hasSpecial) {
msg.textContent = "Average Password";
msg.style.color = "orange";
}
else if (hasDigit && hasLetter && hasSpecial) {
msg.textContent = "Strong Password";
msg.style.color = "green";
}
};

/* PASSWORD MATCH */
repasswordInput?.addEventListener("keyup", function () {
const matchMsg = document.getElementById("matchMsg");

if (passwordInput.value !== repasswordInput.value) {
matchMsg.textContent = "Passwords do not match";
matchMsg.style.color = "red";
} else {
matchMsg.textContent = "Passwords match";
matchMsg.style.color = "green";
}
});

/* FINAL CHECK */
form?.addEventListener("submit", function (e) {
if (passwordInput.value !== repasswordInput.value) {
e.preventDefault();
alert("Passwords do not match!");
}
});

});

/* Toggle Password */
function togglePassword(id, icon){
const field = document.getElementById(id);
if(field.type==="password"){
field.type="text";
icon.textContent="🙈";
}else{
field.type="password";
icon.textContent="👁";
}
}
</script>

</body>
</html>
