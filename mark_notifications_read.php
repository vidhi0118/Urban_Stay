<?php
$con = mysqli_connect("localhost","root","","pro1");
mysqli_query($con,"UPDATE notifications SET IsRead = 1");
