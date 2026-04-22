<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "pro1");

if (!$con) {
    die("Database connection failed");
}

/* ================= DELETE BOOKING ================= */
if (isset($_GET['cancel_id'])) {
    $cancelId = intval($_GET['cancel_id']);

    mysqli_query($con, "DELETE FROM payment WHERE BookingId='$cancelId'");
    mysqli_query($con, "DELETE FROM booking WHERE BookingId='$cancelId'");

    echo "<script>alert('Booking removed successfully!'); window.location.href='booking.php';</script>";
    exit();
}

/* ================= UPDATE BOOKING ================= */
if (isset($_POST['update'])) {
    $id   = intval($_POST['id']);
    $date = $_POST['date'];

    mysqli_query($con,"
        UPDATE booking
        SET BookingDate='".mysqli_real_escape_string($con,$date)."'
        WHERE BookingId='$id'
    ");

    echo "<script>alert('Booking updated successfully!'); window.location.href='booking.php';</script>";
    exit();
}

/* ================= FETCH BOOKINGS ================= */
$result = mysqli_query($con,"
SELECT 
    b.BookingId,
    b.PGId,
    b.RoomId,
    b.BookingDate,
    r.Name AS CustomerName,
    r.Mobile,
    r.Email,
    rm.RoomNo,
    p.PaymentMethod,
    p.PaymentStatus
FROM booking b
JOIN regi r ON b.UserEmail = r.Email
JOIN room rm ON b.RoomId = rm.RoomId
LEFT JOIN payment p ON b.BookingId = p.BookingId
ORDER BY b.BookingId DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin - Manage Bookings</title>
<meta charset="utf-8">
<style>
body { font-family: 'Poppins', sans-serif; background:#eef2f3; padding:20px; }
h2 { text-align:center; }
table { border-collapse: collapse; width:95%; margin:auto; background:#fff; }
th, td { border:1px solid #ddd; padding:8px; text-align:center; }
th { background:#c2e9fb; }
.update { background:green; color:white; border:none; padding:5px 10px; }
.cancel { background:red; color:white; padding:5px 10px; text-decoration:none; }
</style>
</head>
<body>

<h2>📅 Booking Management</h2>

<table>
<tr>
    <th>ID</th>
    <th>PG ID</th>
    <th>Room No</th>
    <th>Customer</th>
    <th>Mobile</th>
    <th>Email</th>
    <th>Booking Date</th>
    <th>Payment Method</th>
    <th>Payment Status</th>
    <th>Action</th>
</tr>

<?php while($row = mysqli_fetch_assoc($result)) { ?>
<tr>
<form method="post">
    <td>
        <?php echo $row['BookingId']; ?>
        <input type="hidden" name="id" value="<?php echo $row['BookingId']; ?>">
    </td>

    <td><?php echo htmlspecialchars($row['PGId']); ?></td>

    <td><?php echo htmlspecialchars($row['RoomNo']); ?></td>

    <td><?php echo htmlspecialchars($row['CustomerName']); ?></td>

    <td><?php echo htmlspecialchars($row['Mobile']); ?></td>

    <td><?php echo htmlspecialchars($row['Email']); ?></td>

    <td>
        <input type="date" name="date"
               value="<?php echo htmlspecialchars($row['BookingDate']); ?>">
    </td>

    <td>
        <?php echo $row['PaymentMethod'] ?? '—'; ?>
    </td>

    <td>
        <?php echo $row['PaymentStatus'] ?? 'Pending'; ?>
    </td>

    <td>
        <button type="submit" name="update" class="update">Update</button>
        <a href="booking.php?cancel_id=<?php echo $row['BookingId']; ?>"
           class="cancel"
           onclick="return confirm('Delete this booking?');">
           Remove
        </a>
    </td>
</form>
</tr>
<?php } ?>

</table>

</body>
</html>