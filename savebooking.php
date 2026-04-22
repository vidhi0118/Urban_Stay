<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "project");

if (!isset($_SESSION['user_email'])) {
    // If not logged in, block access
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pgid = $_POST['pgid'];
    $roomno = $_POST['roomno'];

    // Take name & email from session only
    $name = $_SESSION['user_name'];
    $email = $_SESSION['user_email'];

    $mobile = $_POST['mobile'];
    $date = $_POST['date'];
    $payment_method = $_POST['payment_method']; // COD / NetBanking / UPI / Card

    // Check if room is already booked on selected date
    $checkQuery = "SELECT * FROM booking WHERE RoomNo='$roomno' AND BookingDate='$date'";
    $checkResult = mysqli_query($con, $checkQuery);

    if (mysqli_num_rows($checkResult) > 0) {
        echo "<script>alert('❌ Sorry! Room $roomno is already booked on $date.'); window.history.back();</script>";
        exit();
    }

    // Insert booking
    $query = "INSERT INTO booking (PGId, RoomNo, CustomerName, Mobile, Email, BookingDate, PaymentMethod, Status) 
              VALUES ('$pgid', '$roomno', '$name', '$mobile', '$email', '$date', '$payment_method', 'Pending')";

    if (mysqli_query($con, $query)) {
        $bookingId = mysqli_insert_id($con);

        // ✅ Show success alert and redirect to dashboard
        echo "<script>alert('✅ Booking confirmed successfully!'); window.location='user_dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>
