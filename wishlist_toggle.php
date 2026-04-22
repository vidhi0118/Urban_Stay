<?php
session_start();
$con=mysqli_connect("localhost","root","","pro1");

if(!isset($_SESSION['user_email'])){
echo "login_required";
exit;
}

$user=$_SESSION['user_email'];
$pgid=intval($_POST['pgid']);

$check=mysqli_query($con,"
SELECT * FROM wishlist
WHERE UserEmail='$user' AND PGId='$pgid'
");

if(mysqli_num_rows($check)>0){

mysqli_query($con,"
DELETE FROM wishlist
WHERE UserEmail='$user' AND PGId='$pgid'
");

echo "removed";

}else{

mysqli_query($con,"
INSERT INTO wishlist(UserEmail,PGId)
VALUES('$user','$pgid')
");

echo "added";

}
?>