<?php
require_once('../tcpdf/tcpdf.php');

$con = mysqli_connect("localhost","root","","pro1");
if(!$con){ die("DB failed"); }

/* FILTER */
$condition = "";
if(isset($_GET['start_date']) && isset($_GET['end_date'])){
  $condition = " AND DATE(PaymentDate) BETWEEN '{$_GET['start_date']}' AND '{$_GET['end_date']}' ";
}

/* CREATE PDF */
$pdf = new TCPDF();
$pdf->AddPage();

/* TITLE */
$html = "<h2>Payment Report</h2><br>";

$html .= "
<table border='1' cellpadding='5'>
<tr style='background-color:#f2f2f2;'>
<th>ID</th>
<th>Booking</th>
<th>User</th>
<th>PG</th>
<th>Room</th>
<th>Method</th>
<th>Amount</th>
<th>Status</th>
<th>Date</th>
</tr>
";

/* DATA */
$query = mysqli_query($con,"
SELECT PaymentId, BookingId, UserId, PGId, RoomId, PaymentMethod, Amount, PaymentStatus, PaymentDate
FROM payment
WHERE 1 $condition
ORDER BY PaymentDate DESC
");

while($row = mysqli_fetch_assoc($query)){
$html .= "<tr>
<td>{$row['PaymentId']}</td>
<td>{$row['BookingId']}</td>
<td>{$row['UserId']}</td>
<td>{$row['PGId']}</td>
<td>{$row['RoomId']}</td>
<td>{$row['PaymentMethod']}</td>
<td>₹{$row['Amount']}</td>
<td>{$row['PaymentStatus']}</td>
<td>{$row['PaymentDate']}</td>
</tr>";
}

$html .= "</table>";

$pdf->writeHTML($html);

/* DOWNLOAD */
$pdf->Output("payment_report.pdf","D");
?>