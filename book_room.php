<?php
session_start();

/* ================= SECURITY ================= */
if (!isset($_SESSION['user_email'])) {
    die("Unauthorized access");
}

/* ================= DB CONNECTION ================= */
$con = mysqli_connect("localhost", "root", "", "pro1");
if (!$con) {
    die("Database error");
}

/* ================= INCLUDE MAILER ================= */
require_once "mailer.php";

/* ================= GET INPUT ================= */
$pgid     = $_POST['pgid'] ?? '';
$roomid   = $_POST['roomid'] ?? '';
$duration = $_POST['duration'] ?? '';
$movein   = $_POST['movein_date'] ?? '';
$payment  = $_POST['payment_mode'] ?? '';
$email    = $_SESSION['user_email'];

if ($pgid=='' || $roomid=='' || $duration=='' || $movein=='' || $payment=='') {
    die("All fields are required");
}

/* ================= DATE VALIDATION ================= */
if ($movein < date('Y-m-d')) {
    die("Invalid move-in date");
}

/* ================= CHECK ROOM ================= */
$roomQ = mysqli_query($con, "
    SELECT * FROM room 
    WHERE RoomId='$roomid' AND Availability='Available'
");

if (mysqli_num_rows($roomQ) == 0) {
    die("Room already booked");
}

$room = mysqli_fetch_assoc($roomQ);

/* ================= FETCH PG ================= */
$pgQ = mysqli_query($con, "SELECT * FROM pgdetail WHERE PGId='$pgid'");
$pg  = mysqli_fetch_assoc($pgQ);

/* ================= CALCULATE TOTAL ================= */
$monthlyRent = (int)$room['Amount'];
$months      = (int)$duration;
$total       = $monthlyRent * $months;

/* ================= INSERT BOOKING ================= */
mysqli_query($con, "
INSERT INTO booking
(PGId, RoomId, UserEmail, MoveInDate, Duration, TotalAmount, PaymentMode)
VALUES
('$pgid','$roomid','$email','$movein','$months','$total','$payment')
");

$bookingId = mysqli_insert_id($con);

/* ================= UPDATE ROOM ================= */
mysqli_query($con, "
UPDATE room SET Availability='Booked'
WHERE RoomId='$roomid'
");

/* ================= GENERATE PDF ================= */
require_once "dompdf/autoload.inc.php";
use Dompdf\Dompdf;

// The styling here mimics the Gmail layout in your screenshot
$html = "
<style>
    body { 
        font-family: 'Helvetica', 'Arial', sans-serif; 
        font-size: 14px; 
        line-height: 1.6; 
        color: #333;
    }
    .header { 
        color: #1a73e8; 
        font-size: 22px; 
        font-weight: bold; 
        margin-bottom: 20px; 
    }
    .content-table { 
        width: 100%; 
        border-collapse: collapse; 
        margin-top: 10px; 
    }
    .content-table td { 
        padding: 4px 0; 
        vertical-align: top;
    }
    .label { 
        font-weight: bold; 
        width: 120px; 
    }
    .footer {
        margin-top: 30px;
    }
</style>

<div class='header'>Booking Confirmed 🎉</div>

<p>Dear User,</p>
<p>Your booking has been successfully confirmed.</p>

<table class='content-table'>
    <tr>
        <td class='label'>Booking ID:</td>
        <td>{$bookingId}</td>
    </tr>
    <tr>
        <td class='label'>PG Name:</td>
        <td>{$pg['PGName']}</td>
    </tr>
    <tr>
        <td class='label'>Room No:</td>
        <td>{$room['RoomNo']}</td>
    </tr>
    <tr>
        <td class='label'>Move-in Date:</td>
        <td>{$movein}</td>
    </tr>
    <tr>
        <td class='label'>Duration:</td>
        <td>{$months} Months</td>
    </tr>
    <tr>
        <td class='label'>Total Amount:</td>
        <td>₹ {$total}</td>
    </tr>
</table>

<p style='margin-top:20px;'>
    📎 Your booking confirmation PDF is attached.
</p>

<div class='footer'>
    Regards,<br>
    <b>Urban Stay Team</b>
</div>
";

$dompdf = new Dompdf();
// Enable remote images/emojis support if needed
$options = $dompdf->getOptions();
$options->set('isRemoteEnabled', true);
$dompdf->setOptions($options);

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

/* ================= SAVE PDF ================= */
$pdfFile = "booking_{$bookingId}.pdf";
file_put_contents($pdfFile, $dompdf->output());

/* ================= SEND EMAIL WITH SAME PDF ================= */
$emailSubject = "🏠 Urban Stay – Booking Confirmed (ID: {$bookingId})";

$emailBody = "
<div style='font-family:Arial; font-size:14px'>
<h2 style='color:#2F80ED'>Booking Confirmed 🎉</h2>

<p>Dear User,</p>

<p>Your booking has been successfully confirmed.</p>

<p>
<b>Booking ID:</b> {$bookingId}<br>
<b>PG Name:</b> {$pg['PGName']}<br>
<b>Room No:</b> {$room['RoomNo']}<br>
<b>Move-in Date:</b> {$movein}<br>
<b>Duration:</b> {$months} Months<br>
<b>Total Amount:</b> ₹ {$total}
</p>

<p>
📎 Your booking confirmation PDF is attached.
</p>

<p>
Regards,<br>
<b>Urban Stay Team</b>
</p>
</div>
";

sendMail($email, $emailSubject, $emailBody, $pdfFile);
?>

<!DOCTYPE html>
<html>
<head>
<title>Booking Successful</title>
<link rel="stylesheet" href="bootstrap.min.css">
</head>

<body class="d-flex justify-content-center align-items-center" style="height:100vh;background:#f4f6fb">

<div class="bg-white p-4 shadow rounded text-center">
  <h3 class="text-success">🎉 Booking Successful</h3>
  <p>Your room has been booked successfully.</p>

  <a href="<?php echo $pdfFile; ?>" target="_blank" class="btn btn-primary mb-2">
    Download / Print PDF
  </a>

  <br>
  <a href="index.php">Go to Home</a>
</div>

</body>
</html>
