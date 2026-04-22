<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "pro1");

if (!$con) {
  die("Database connection failed");
}

if (isset($_POST['login'])) {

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
  <title>Owner Login</title>
  <link rel="stylesheet" href="bootstrap.min.css">
</head>

<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow p-4 mx-auto" style="max-width:400px;">
    <h3 class="text-center mb-3">PG Owner Login</h3>

    <?php if (isset($error)) { ?>
      <div class="alert alert-danger text-center">
        <?= $error; ?>
      </div>
    <?php } ?>

    <form method="post">

      <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <button type="submit" name="login" class="btn btn-primary w-100">
        Login
      </button>

      <div class="text-center mt-3">
        <a href="owner_register.php">New Owner? Register here</a>
      </div>

    </form>
  </div>
</div>

</body>
</html>
