<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $_SESSION['booking_data'] = $_POST; // save booking details
} elseif (!isset($_SESSION['booking_data'])) {
    header("Location: index.php");
    exit();
}
$booking = $_SESSION['booking_data'];
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dummy Payment</title>
  <link rel="stylesheet" href="bootstrap.min.css">
</head>
<body class="p-4">
  <div class="container" style="max-width:500px;">
    <h3>Dummy Payment Page</h3>
    <p><strong>Room:</strong> <?php echo htmlspecialchars($booking['roomno']); ?></p>
    <p><strong>PG:</strong> <?php echo htmlspecialchars($booking['pgid']); ?></p>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($booking['name']); ?></p>
    <p><strong>Amount:</strong> ₹1000 (dummy)</p>
    <form method="POST" action="process_dummy.php">
      <button name="result" value="success" class="btn btn-success w-100 mb-2">Simulate Success</button>
      <button name="result" value="fail" class="btn btn-danger w-100">Simulate Failure</button>
    </form>
  </div>
</body>
</html>
