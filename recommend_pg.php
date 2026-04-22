<?php
$con=mysqli_connect("localhost","root","","pro1");

$city=$_GET['city'] ?? '';
$budget=$_GET['budget'] ?? '';

$q=mysqli_query($con,"
SELECT p.PGName,p.City,r.Amount,p.Image
FROM pgdetail p
JOIN room r ON p.PGId=r.PGId
WHERE r.Amount <= '$budget'
AND p.City LIKE '%$city%'
GROUP BY p.PGId
");
?>

<!DOCTYPE html>
<html>

<head>

<title>Recommended PG</title>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">

</head>

<body>

<div class="container mt-4">

<h3>Find Recommended PG</h3>

<form method="get" class="row mb-4">

<div class="col-md-4">

<input type="text" name="city" placeholder="City" class="form-control">

</div>

<div class="col-md-4">

<input type="number" name="budget" placeholder="Max Budget" class="form-control">

</div>

<div class="col-md-2">

<button class="btn btn-primary">Find PG</button>

</div>

</form>

<div class="row">

<?php while($row=mysqli_fetch_assoc($q)){ ?>

<div class="col-md-4 mb-4">

<div class="card">

<img src="uploads/pg/<?= $row['Image'] ?>" class="card-img-top">

<div class="card-body">

<h5><?= $row['PGName'] ?></h5>

<p><?= $row['City'] ?></p>

<p>₹<?= $row['Amount'] ?>/month</p>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</body>

</html>