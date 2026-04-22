<?php
session_start();

if (!isset($_SESSION['user_email'])) {
  header("Location: login.php");
  exit();
}

$con = mysqli_connect("localhost","root","","pro1");
if(!$con){
  die("Database connection failed");
}

$user = $_SESSION['user_email'];

$bookings = mysqli_query($con,"
  SELECT b.*, p.PGName, r.RoomNo, r.Amount
  FROM booking b
  JOIN pgdetail p ON b.PGId = p.PGId
  JOIN room r ON b.RoomId = r.RoomId
  WHERE b.UserEmail='$user'
  ORDER BY b.BookingDate DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>My Bookings | Urban Stay</title>
<link rel="stylesheet" href="bootstrap.min.css">
<style>
.badge-cancelled{
  background:#6c757d;
}
.badge-confirmed{
  background:#198754;
}
.badge-penalty{
  background:#dc3545;
}
.small-text{
  font-size:13px;
}
</style>
</head>

<body class="bg-light">

<div class="container mt-5">

<h4 class="mb-4">My Bookings</h4>

<?php if(mysqli_num_rows($bookings)==0){ ?>

  <p class="text-muted">No bookings yet.</p>

<?php } else { ?>

<table class="table table-bordered align-middle">
<thead class="table-dark">
<tr>
  <th>PG</th>
  <th>Room</th>
  <th>Rent</th>
  <th>Status</th>
  <th>Move-in Date</th>
  <th>Action</th>
</tr>
</thead>

<tbody>

<?php while($b = mysqli_fetch_assoc($bookings)){

  $today  = new DateTime(date('Y-m-d'));
  $movein = new DateTime($b['MoveInDate']);
  $daysLeft = (int)$today->diff($movein)->format('%r%a');
?>

<tr>
  <td><?php echo htmlspecialchars($b['PGName']); ?></td>

  <td><?php echo htmlspecialchars($b['RoomNo']); ?></td>

  <td>₹ <?php echo $b['TotalAmount']; ?></td>

  <td>
    <?php if($b['Status']=='cancelled'){ ?>
      <span class="badge badge-cancelled">Cancelled</span>
    <?php } elseif($b['PaymentStatus']=='Penalty Applied'){ ?>
      <span class="badge badge-penalty">Penalty Applied</span>
    <?php } else { ?>
      <span class="badge badge-confirmed">Confirmed</span>
    <?php } ?>
  </td>

  <td><?php echo date("d M Y", strtotime($b['MoveInDate'])); ?></td>

  <td>
    <?php if($b['Status']=='confirmed'){ ?>

      <?php if($daysLeft >= 7){ ?>
        <a href="cancel_booking.php?id=<?php echo $b['BookingId']; ?>"
           onclick="return confirm('Are you sure you want to cancel this booking?');"
           class="btn btn-sm btn-danger">
          Cancel
        </a>
      <?php } else { ?>
        <span class="text-danger small-text">
          Cancellation locked<br>
          (&lt; 7 days)
        </span>
      <?php } ?>

    <?php } else { ?>
      <span class="text-muted small-text">—</span>
    <?php } ?>
  </td>
</tr>

<?php } ?>

</tbody>
</table>

<?php } ?>

<a href="index.php" class="btn btn-secondary mt-3">Back to Home</a>

</div>

</body>
</html>
