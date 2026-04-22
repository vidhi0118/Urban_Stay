<?php
session_start();
$con = mysqli_connect("localhost","root","","pro1");
$bookingId = $_GET['booking_id'];

// Fetch all details for the PDF
$res = mysqli_query($con, "SELECT b.*, p.PGName, r.RoomNo 
    FROM booking b 
    JOIN pgdetail p ON b.PGId = p.PGId 
    JOIN room r ON b.RoomId = r.RoomId 
    WHERE b.BookingId = '$bookingId'");
$booking = mysqli_fetch_assoc($res);

// --- PDF GENERATION ---
require_once "dompdf/autoload.inc.php";
use Dompdf\Dompdf;

$html = "
<div style='font-family: Arial, sans-serif; color: #333;'>
    <h2 style='color: #1a73e8; margin-bottom: 5px;'>Booking Confirmed </h2>
    <p>Dear User,</p>
    <p>Your booking has been successfully confirmed.</p>
    <div style='margin: 20px 0;'>
        <table style='width: 100%; line-height: 2;'>
            <tr><td style='font-weight: bold; width: 150px;'>Booking ID:</td><td>{$booking['BookingId']}</td></tr>
            <tr><td style='font-weight: bold;'>PG Name:</td><td>{$booking['PGName']}</td></tr>
            <tr><td style='font-weight: bold;'>Room No:</td><td>{$booking['RoomNo']}</td></tr>
            <tr><td style='font-weight: bold;'>Move-in Date:</td><td>{$booking['MoveInDate']}</td></tr>
            <tr><td style='font-weight: bold;'>Duration:</td><td>{$booking['Duration']} Months</td></tr>
            <tr><td style='font-weight: bold;'>Total Amount:</td><td> {$booking['TotalAmount']}</td></tr>
        </table>
    </div>
    <p> Your booking confirmation PDF is attached.</p>
    <p style='margin-top: 30px;'>Regards,<br><b>Urban Stay Team</b></p>
</div>";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$pdfFile = "booking_{$bookingId}.pdf";
file_put_contents($pdfFile, $dompdf->output());

// --- SEND EMAIL ---
require_once "mailer.php";
$subject = " Urban Stay  Booking Confirmed ";
sendMail($booking['UserEmail'], $subject, $html, $pdfFile);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Successful</title>
    <link rel="stylesheet" href="bootstrap.min.css">
</head>
<body class="text-center" style="padding-top: 100px; background: #f4f7f6;">
    <div class="card d-inline-block p-5 shadow">
        <h2 class="text-success">🎉 Payment Successful!</h2>
        <p>A confirmation email with your PDF has been sent to <b><?php echo $booking['UserEmail']; ?></b></p>
        <a href="<?php echo $pdfFile; ?>" class="btn btn-primary">Download Receipt</a>
        <br><br>
        <a href="index.php">Back to Home</a>
    </div>
</body>
</html>