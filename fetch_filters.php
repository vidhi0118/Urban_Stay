<?php

$con = mysqli_connect("localhost","root","","pro1");

$data = [];

/* Cities */

$cities = mysqli_query($con,"
SELECT DISTINCT City
FROM pgdetail
WHERE 1
ORDER BY City
");

while($row=mysqli_fetch_assoc($cities)){
$data['cities'][] = $row['City'];
}

/* PG Types (Gender) */

$types = mysqli_query($con,"
SELECT DISTINCT PGType
FROM pgdetail
WHERE IsVerified = 1
ORDER BY PGType
");

while($row=mysqli_fetch_assoc($types)){
$data['types'][] = $row['PGType'];
}

echo json_encode($data);

?>