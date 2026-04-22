
<?php

$con=mysqli_connect("localhost","root","","pro1");

$pgid=$_GET['pgid'];

$q=mysqli_query($con,"
SELECT RoomId,RoomNo,Amount,Availability
FROM room
WHERE PGId='$pgid'
");

echo "<option value=''>Select Room</option>";

while($r=mysqli_fetch_assoc($q)){

echo "<option 
data-room='{$r['RoomNo']}'
data-price='{$r['Amount']}'
data-avail='{$r['Availability']}'
value='{$r['RoomId']}'

>Room {$r['RoomNo']} - ₹{$r['Amount']}</option>";

}