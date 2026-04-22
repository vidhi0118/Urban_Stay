<?php
/* ================= PHP LOGIC ================= */
if (isset($_POST['s'])) {

  $nm = $_POST['nm'];
  $e  = $_POST['e'];
  $mn = $_POST['mn'];
  $gn = $_POST['gn'];
  $pw = md5($_POST['pw']);   

  // DATABASE CONNECTION
  $con = mysqli_connect("localhost", "root", "", "pro1");
  require 'mailer.php';

  // FILE UPLOADS
 $photo   = time() . "_photo_" . $_FILES['photo']['name'];
$idproof = time() . "_id_" . $_FILES['idproof']['name'];


  $photo_tmp   = $_FILES['photo']['tmp_name'];
  $idproof_tmp = $_FILES['idproof']['tmp_name'];

  if (!is_dir("uploads/users")) {
    mkdir("uploads/users", 0777, true);
  }

  move_uploaded_file($photo_tmp, "uploads/users/" . $photo);
  move_uploaded_file($idproof_tmp, "uploads/users/" . $idproof);

  // CHECK EMAIL
  $select = "SELECT * FROM regi WHERE Email='$e'";
  $result = mysqli_query($con, $select);

  if (mysqli_num_rows($result) > 0) {

    echo "<script>
      alert('Email already exists, Please use another email');
      window.location.href='registration.php';
    </script>";

  } else {

    $register = "
      INSERT INTO regi
      (Name, Email, MobileNo, Gender, Password, Photo, IdProof, Status, CreatedAt)
      VALUES
      ('$nm','$e','$mn','$gn','$pw','$photo','$idproof','pending', NOW())
    ";

    if (mysqli_query($con, $register)) {

      /* ================= WELCOME EMAIL ================= */
      $loginUrl = "http://localhost/MINI PROJECT(US)/login.php";

      $message = "
        <div style='font-family:Poppins,Arial,sans-serif; padding:20px;'>
          <h2 style='color:#6c63ff;'>Welcome to Urban Stay 🎉</h2>

          <p>Hello <b>$nm</b>,</p>

          <p>Your registration was <b>successful</b>.</p>

          <p>
            🔒 Your account is currently under <b>admin approval</b>.<br>
            You will receive another email once your account is approved.
          </p>

          <br>

          <a href='$loginUrl'
             style='display:inline-block;
                    padding:12px 25px;
                    background:#6c63ff;
                    color:#ffffff;
                    text-decoration:none;
                    border-radius:30px;
                    font-weight:500;'>
            Login to Urban Stay
          </a>

          <br><br>

          <p style='color:#555;'>Thank you for choosing <b>Urban Stay</b>.</p>

          <p>— Team Urban Stay</p>
        </div>
      ";

      sendMail(
        $e,
        "Welcome to Urban Stay Registration Successful",
        $message
      );

      echo "<script>
        alert('Registration successful! Please check your email.');
        window.location.href='login.php';
      </script>";

    } else {
      echo "<script>alert('Registration failed. Try again.');</script>";
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>User Registration | Urban Stay</title>

<link rel="stylesheet" href="bootstrap.min.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* ================= GLOBAL ================= */
body {
  margin: 0;
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #f8f9fc, #eae9ff);
}

/* ================= HEADING ================= */
h2 {
  text-align: center;
  margin-top: 30px;
  font-weight: 700;
  color: #333;
}

/* ================= FORM CONTAINER ================= */
.container-box {
  max-width: 520px;
  margin: 40px auto;
  background: #ffffff;
  padding: 35px;
  border-radius: 18px;
  box-shadow: 0 25px 45px rgba(0,0,0,0.12);
}

/* ================= FORM ================= */
.registration-form label {
  font-weight: 500;
  margin-top: 12px;
  color: #444;
}

.registration-form input[type="text"],
.registration-form input[type="email"],
.registration-form input[type="password"],
.registration-form input[type="file"] {
  width: 100%;
  padding: 10px 14px;
  margin-top: 6px;
  border-radius: 10px;
  border: 1px solid #ccc;
  font-size: 15px;
}

.registration-form input[type="radio"] {
  margin-right: 6px;
}

.registration-form span {
  font-size: 13px;
}

/* ================= BUTTON ================= */
.registration-form button {
  width: 100%;
  margin-top: 25px;
  padding: 12px;
  border: none;
  border-radius: 30px;
  background: #6c63ff;
  color: white;
  font-size: 16px;
  font-weight: 500;
  cursor: pointer;
}

.registration-form button:hover {
  background: #584efc;
}

/* ================= LINK ================= */
.registration-form a {
  display: block;
  text-align: center;
  margin-top: 18px;
  color: #6c63ff;
  font-weight: 500;
  text-decoration: none;
}
</style>

<script>
/* ================= YOUR ORIGINAL VALIDATIONS (UNCHANGED) ================= */

function name_data() {
  var v = document.getElementById("nm").value;
  var flag = true;
  for (var i = 0; i < v.length; i++) {
    var p = v.substr(i, 1);
    if (!((p >= "a" && p <= "z") || (p >= "A" && p <= "Z") || p == " ")) {
      flag = false;
      break;
    }
  }
  if (!flag) {
    document.getElementById("e1").innerHTML = "<font color='red'>Invalid name</font>";
    f1.nm.value = "";
    f1.nm.focus();
  } else {
    document.getElementById("e1").innerHTML = "";
  }
  return flag;
}

function mn_data() {
  var m = document.getElementById("mn").value;
  for (var i = 0; i < m.length; i++) {
    var d = m.substr(i, 1);
    if (!(d >= "0" && d <= "9")) {
      document.getElementById("e2").innerHTML = "<font color=red>Invalid mobileNo</font>";
      f1.mn.value = "";
      f1.mn.focus();
      return false;
    }
  }
  document.getElementById("e2").innerHTML = "";
  return true;
}

function password_data() {
  var v = document.getElementById("pw").value;
  var d = 0, ch = 0, sp = 0;

  for (var i = 0; i < v.length; i++) {
    var part = v.substr(i, 1);
    if (part >= '0' && part <= '9') d++;
    else if ((part >= 'a' && part <= 'z') || (part >= 'A' && part <= 'Z')) ch++;
    else if (part == '@' || part == '.' || part == '_' || part == '-' || part == '#') sp++;
  }

  if (v.length >= 6 && d > 0 && ch > 0 && sp > 0) {
    msg_pw.innerHTML = "<font color='green'>Strong Password ✔</font>";
    return true;
  }
  msg_pw.innerHTML = "<font color='orange'>Average password</font>";
  return true;
}

function confirm_password_data() {
  if (pw.value === cpw.value) {
    msg_cpw.innerHTML = "<font color='green'>Passwords matched</font>";
    return true;
  }
  msg_cpw.innerHTML = "<font color='red'>Passwords do not match</font>";
  return false;
}
</script>
</head>

<body>

<h2>User Registration</h2>

<div class="container-box">
<form method="post"
      name="f1"
      class="registration-form"
      enctype="multipart/form-data"
      onsubmit="return name_data() && mn_data() && password_data() && confirm_password_data();">

<label>Name</label>
<input type="text" name="nm" id="nm" onkeyup="name_data()" required>
<span id="e1"></span>

<label>Email</label>
<input type="email" name="e" required>

<label>Mobile No</label>
<input type="text" name="mn" id="mn" maxlength="10" onkeyup="mn_data()" required>
<span id="e2"></span>

<label>Gender</label><br>
<input type="radio" name="gn" value="male" required> Male
<input type="radio" name="gn" value="female" checked required> Female <br>

<label>Password</label>
<input type="password" name="pw" id="pw" onkeyup="password_data(); confirm_password_data();" required>
<span id="msg_pw"></span>

<label>Confirm Password</label>
<input type="password" name="cpw" id="cpw" onkeyup="confirm_password_data()" required>
<span id="msg_cpw"></span>

<label>Photo</label>
<input type="file" name="photo" required>

<label>ID Proof</label>
<input type="file" name="idproof" required>

<button type="submit" name="s">Register</button>

<a href="login.php">Already have an account? Login here</a>

</form>
</div>

</body>
</html>
