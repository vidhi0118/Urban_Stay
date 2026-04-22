<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "pro1");

if (!$con) {
  die("Database connection failed");
}

if (isset($_POST['register'])) {

  $name   = mysqli_real_escape_string($con, $_POST['name']);
  $email  = mysqli_real_escape_string($con, $_POST['email']);
  $mobile = mysqli_real_escape_string($con, $_POST['mobile']);
  $pass   = $_POST['password'];
  $repass = $_POST['repassword'];

  /* PASSWORD MATCH CHECK */
  if ($pass !== $repass) {
    echo "<script>alert('Passwords do not match');</script>";
  } else {

    $password = md5($pass);

    /* ========= FILE UPLOAD ========= */

    $photoName   = $_FILES['photo']['name'];
    $idName      = $_FILES['idproof']['name'];

    $photoTmp    = $_FILES['photo']['tmp_name'];
    $idTmp       = $_FILES['idproof']['tmp_name'];

    // Create folders if not exist
    $photoFolder = "uploads/users/";
    $idFolder    = "uploads/ids/";

    if (!is_dir($photoFolder)) {
      mkdir($photoFolder, 0777, true);
    }

    if (!is_dir($idFolder)) {
      mkdir($idFolder, 0777, true);
    }

    // Create unique file names (to avoid overwrite)
    $photoFinalName = time() . "_photo_" . basename($photoName);
    $idFinalName    = time() . "_id_" . basename($idName);

    $photoPath = $photoFolder . $photoFinalName;
    $idPath    = $idFolder . $idFinalName;

    // Check email already exists
    $check = mysqli_query($con, "SELECT * FROM owner WHERE Email='$email'");
    if (mysqli_num_rows($check) > 0) {
      echo "<script>alert('Email already registered');</script>";
    } else {

      // Upload files safely
      if (move_uploaded_file($photoTmp, $photoPath) && 
          move_uploaded_file($idTmp, $idPath)) {

        mysqli_query($con, "
          INSERT INTO owner 
          (Name, Email, MobileNo, Password, Photo, IdProof, Status)
          VALUES
          ('$name','$email','$mobile','$password',
           '$photoFinalName','$idFinalName','pending')
        ");

        echo "<script>
          alert('Registration successful! Please wait for admin approval.');
          window.location='owner_login.php';
        </script>";

      } else {
        echo "<script>alert('File upload failed. Please try again.');</script>";
      }
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Owner Registration | Urban Stay</title>
  <link rel="stylesheet" href="bootstrap.min.css">

  <style>
    body {
      background: linear-gradient(135deg, #f7d1ff, #d6c2ff);
      font-family: Arial, sans-serif;
    }
    .register-box {
      max-width: 500px;
      margin: 60px auto;
      background: #fff;
      padding: 30px;
      border-radius: 10px;
      box-shadow: 0 0 15px rgba(0,0,0,0.1);
    }
    h3 {
      text-align: center;
      margin-bottom: 20px;
      font-weight: bold;
    }
    small {
      font-size: 13px;
    }
    .toggle-eye{
  position:absolute;
  right:12px;
  top:38px;
  cursor:pointer;
  font-size:22px;
  transition:transform .2s;
}

.toggle-eye:hover{
  transform:rotate(12deg) scale(1.15);
}

.toggle-eye:active{
  transform:scaleY(0.3);
}


  </style>
</head>

<body>

<div class="register-box">
  <h3>PG Owner Registration</h3>

  <form method="post" enctype="multipart/form-data">

    <div class="mb-3">
      <label>Owner Name</label>
      <input type="text" name="name" id="name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label>Mobile No</label>
      <input type="text" name="mobile" id="mobile"
             class="form-control" maxlength="10" required>
    </div>

    <div class="mb-3 position-relative">
  <label>Password</label>
  <input type="password" name="password" id="password"
         class="form-control" required onkeyup="checkPasswordStrength()">
  <span class="toggle-eye" onclick="togglePassword('password', this)">👁</span>
  <small id="passwordMsg"></small>
</div>

<div class="mb-3 position-relative">
  <label>Retype Password</label>
  <input type="password" name="repassword" id="repassword"
         class="form-control" required>
  <span class="toggle-eye" onclick="togglePassword('repassword', this)">👁</span>
  <small id="matchMsg"></small>
</div>


    <div class="mb-3">
      <label>Owner Photo</label>
      <input type="file" name="photo" class="form-control" accept="image/*" required>
    </div>

    <div class="mb-3">
      <label>ID Proof (Aadhar / PAN)</label>
      <input type="file" name="idproof" class="form-control" required>
    </div>

    <button type="submit" name="register" class="btn btn-primary w-100">
      Register
    </button>

    <div class="text-center mt-3">
      <a href="owner_login.php">Already registered? Login</a>
    </div>

  </form>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {

  const nameInput = document.getElementById("name");
  const mobileInput = document.getElementById("mobile");
  const passwordInput = document.getElementById("password");
  const repasswordInput = document.getElementById("repassword");
  const form = document.querySelector("form");

  /* NAME – only characters */
  nameInput.addEventListener("keypress", function (e) {
    if (!/[a-zA-Z\s]/.test(e.key)) e.preventDefault();
  });

  /* MOBILE – only digits */
  mobileInput.addEventListener("keypress", function (e) {
    if (!/[0-9]/.test(e.key)) e.preventDefault();
  });

  mobileInput.addEventListener("input", function () {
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
    else if (pass.length >= 6 && hasDigit && !hasLetter && !hasSpecial) {
      msg.textContent = "Weak Password";
      msg.style.color = "red";
    } 
    else if (pass.length >= 6 && hasDigit && hasLetter && !hasSpecial) {
      msg.textContent = "Average Password";
      msg.style.color = "orange";
    } 
    else if (pass.length >= 6 && hasDigit && hasLetter && hasSpecial) {
      msg.textContent = "Strong Password";
      msg.style.color = "green";
    }
  };

  /* PASSWORD MATCH */
  repasswordInput.addEventListener("blur", function () {
    const matchMsg = document.getElementById("matchMsg");
    if (passwordInput.value !== repasswordInput.value) {
      matchMsg.textContent = "Passwords do not match";
      matchMsg.style.color = "red";
    } else {
      matchMsg.textContent = "";
    }
  });
  function togglePassword(id, icon){
  const field = document.getElementById(id);

  if(field.type === "password"){
    field.type = "text";
    icon.textContent = "🙈";
  } else {
    field.type = "password";
    icon.textContent = "👁";
  }
}

  /* FINAL SUBMIT CHECK */
  form.addEventListener("submit", function (e) {
    if (passwordInput.value !== repasswordInput.value) {
      document.getElementById("matchMsg").textContent = "Passwords do not match";
      document.getElementById("matchMsg").style.color = "red";
      e.preventDefault();
    }
  });

});
</script>

</body>
</html>
