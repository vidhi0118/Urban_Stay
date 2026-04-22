<?php
$con = mysqli_connect("localhost","root","","pro1");
if(!$con){ die("DB failed"); }

/* FILTER (optional same as dashboard) */
$condition = "";
if(isset($_GET['start_date']) && isset($_GET['end_date'])){
  $condition = " AND DATE(PaymentDate) BETWEEN '{$_GET['start_date']}' AND '{$_GET['end_date']}' ";
}

/* HEADERS */
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=payment_report.xls");

/* TITLE */
echo "Payment Report\n\n";

/* COLUMN HEADINGS */
echo "PaymentID\tBookingID\tUserID\tPGID\tRoomID\tMethod\tAmount\tStatus\tDate\n";

/* DATA */
$query = mysqli_query($con,"
SELECT PaymentId, BookingId, UserId, PGId, RoomId, PaymentMethod, Amount, PaymentStatus, PaymentDate
FROM payment
WHERE 1 $condition
ORDER BY PaymentDate DESC
");

while($row = mysqli_fetch_assoc($query)){
  echo $row['PaymentId']."\t".
       $row['BookingId']."\t".
       $row['UserId']."\t".
       $row['PGId']."\t".
       $row['RoomId']."\t".
       $row['PaymentMethod']."\t".
       $row['Amount']."\t".
       $row['PaymentStatus']."\t".
       $row['PaymentDate']."\n";
}
?>