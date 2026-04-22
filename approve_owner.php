<?php
$con = mysqli_connect("localhost", "root", "", "pro1");

$id = $_GET['id'];

mysqli_query($con, "
  UPDATE owner 
  SET Status='approved' 
  WHERE OwnerId='$id'
");

header("Location: owner_approval.php");
exit();
?>
