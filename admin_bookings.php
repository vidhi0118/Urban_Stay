<?php
session_start();

$con = mysqli_connect("localhost","root","","pro1");
if(!$con){
  die("Database connection failed");
}

/* ===== DELETE BOOKING ===== */
if(isset($_GET['delete'])){
  $bookingId = (int)$_GET['delete'];

  // Get RoomId before deleting
  $roomQ = mysqli_query($con,"
      SELECT RoomId FROM booking WHERE BookingId='$bookingId'
  ");
  $roomRow = mysqli_fetch_assoc($roomQ);
  $roomId = $roomRow['RoomId'] ?? 0;

  // Delete payment record
  mysqli_query($con,"
      DELETE FROM payment WHERE BookingId='$bookingId'
  ");

  // Delete booking
  mysqli_query($con,"
      DELETE FROM booking WHERE BookingId='$bookingId'
  ");

  // Make room available again
  if($roomId){
    mysqli_query($con,"
        UPDATE room SET Availability='Available'
        WHERE RoomId='$roomId'
    ");
  }

  header("Location: admin_bookings.php");
  exit();
}

/* ===== FETCH BOOKINGS WITH PAYMENT INFO ===== */
$bookings = mysqli_query($con,"
  SELECT 
    b.*, 
    p.PaymentStatus,
    p.Amount,
    p.PaymentMethod
  FROM booking b
  LEFT JOIN payment p ON b.BookingId = p.BookingId
  ORDER BY b.BookingDate DESC
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Admin | Booking Management</title>
<link rel="stylesheet" href="../bootstrap.min.css">
<style>
.badge-success{ background:#198754; }
.badge-warning{ background:#ffc107; color:#000; }
.badge-danger{ background:#dc3545; }
</style>
</head>

<body class="bg-light">

<div class="container mt-5">

<h4 class="mb-4">📦 Booking Management</h4>

<table class="table table-bordered align-middle">
<thead class="table-dark">
<tr>
  <th>ID</th>
  <th>User</th>
  <th>PG</th>
  <th>Room</th>
  <th>Move-in</th>
  <th>Duration</th>
  <th>Amount</th>
  <th>Payment</th>
  <th>Delete</th>
</tr>
</thead>

<tbody>
<?php while($b = mysqli_fetch_assoc($bookings)){ ?>
<tr>

<td>#<?php echo $b['BookingId']; ?></td>
<td><?php echo htmlspecialchars($b['UserEmail']); ?></td>
<td><?php echo $b['PGId']; ?></td>
<td><?php echo $b['RoomId']; ?></td>
<td><?php echo date("d M Y", strtotime($b['MoveInDate'])); ?></td>
<td><?php echo $b['Duration']; ?> month(s)</td>

<td>
  ₹ <?php echo $b['Amount'] ? number_format($b['Amount'],2) : '0.00'; ?>
</td>

<td>
  <?php if($b['PaymentStatus']=='Success'){ ?>
    <span class="badge badge-success">Paid</span>
  <?php } elseif($b['PaymentStatus']=='Refunded'){ ?>
    <span class="badge badge-danger">Refunded</span>
  <?php } else { ?>
    <span class="badge badge-warning">Pending</span>
  <?php } ?>
  <br>
  <small><?php echo $b['PaymentMethod'] ?? '—'; ?></small>
</td>

<td>
  <a href="?delete=<?php echo $b['BookingId']; ?>"
     class="btn btn-sm btn-danger"
     onclick="return confirm('Are you sure you want to delete this booking?');">
     Delete
  </a>
</td>

</tr>
<?php } ?>
</tbody>
</table>

</div>
</body>
</html>