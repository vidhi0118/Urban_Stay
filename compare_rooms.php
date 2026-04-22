
<?php
// Connect to MySQL database
$con=mysqli_connect("localhost","root","","pro1");
?>

<!DOCTYPE html>
<html>
<head>

<title>Compare Rooms</title>
<!-- Bootstrap for UI design -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
/* Page styling */
body{
background:#f5f7fb;
font-family:Segoe UI;
}
/* Card styling */
.card{
border-radius:12px;
}

</style>

</head>

<body>

<div class="container mt-4">

<h3 class="mb-4">Compare Rooms</h3>

<div class="card p-3 mb-4">

<div class="row">

<div class="col-md-4">

<select id="pgSelect" class="form-select">
<option value="">Select PG</option>

<?php
$q=mysqli_query($con,"SELECT PGId,PGName FROM pgdetail WHERE IsVerified=1");

while($pg=mysqli_fetch_assoc($q)){
?>

<option value="<?= $pg['PGId'] ?>">
<?= $pg['PGName'] ?>
</option>

<?php } ?>

</select>

</div>

<div class="col-md-4">

<select id="roomSelect" class="form-select">
<option value="">Select Room</option>
</select>

</div>

<div class="col-md-4">

<button class="btn btn-primary" onclick="addRoom()">
Add to Compare
</button>

</div>

</div>

</div>

<table class="table table-bordered">

<thead>

<tr>

<th>PG Name</th>
<th>Room No</th>
<th>Rent</th>
<th>Availability</th>
<th>Remove</th>

</tr>

</thead>

<tbody id="compareTable">

</tbody>

</table>

</div>

<script>

document.getElementById("pgSelect").addEventListener("change",function(){

let pgid=this.value;

fetch("fetch_rooms.php?pgid="+pgid)
.then(res=>res.text())
.then(data=>{
document.getElementById("roomSelect").innerHTML=data;
});

});

function addRoom(){

let room=document.getElementById("roomSelect");

let selected=room.options[room.selectedIndex];

let pgName=document.getElementById("pgSelect").selectedOptions[0].text;

let roomNo=selected.dataset.room;
let price=selected.dataset.price;
let avail=selected.dataset.avail;

let row=`
<tr>

<td>${pgName}</td>
<td>${roomNo}</td>
<td>₹${price}</td>
<td>${avail}</td>

<td>
<button class="btn btn-danger btn-sm"
onclick="this.parentElement.parentElement.remove()">
Remove
</button>
</td>

</tr>
`;

document.getElementById("compareTable").insertAdjacentHTML("beforeend",row);

}

</script>

</body>
</html>

