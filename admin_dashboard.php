<?php
session_start();
// Database connection remains the same as your code...
$con = mysqli_connect("localhost","root","","pro1");
if(!$con){ die("DB failed"); }

/* FILTER */
$condition="";
if(isset($_GET['start_date']) && isset($_GET['end_date'])){
  $condition=" AND DATE(PaymentDate) BETWEEN '{$_GET['start_date']}' AND '{$_GET['end_date']}' ";
}

/* ALL YOUR SQL QUERIES (KEEP THEM AS IS) */
$totalUsers = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM regi"))[0];
$totalOwners = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM owner"))[0];
$totalPGs = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM pgdetail"))[0];
$totalRooms = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM room"))[0];
$totalBookings = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM booking"))[0];
$totalRevenue = mysqli_fetch_row(mysqli_query($con,"SELECT IFNULL(SUM(Amount),0) FROM payment WHERE PaymentStatus='Success' $condition"))[0];
$success = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM payment WHERE PaymentStatus='Success' $condition"))[0];
$pending = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM payment WHERE PaymentStatus='Pending' $condition"))[0];
$failed = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM payment WHERE PaymentStatus='Failed' $condition"))[0];
$bookedRooms = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM room WHERE Availability='Booked'"))[0];
$availableRooms = $totalRooms - $bookedRooms;
$cancelled = mysqli_fetch_row(mysqli_query($con,"SELECT COUNT(*) FROM booking WHERE LOWER(Status)='cancelled'"))[0];

/* MONTHLY REVENUE */
$months=[]; $revenues=[];
$q=mysqli_query($con,"SELECT DATE_FORMAT(PaymentDate,'%b %Y') m, SUM(Amount) t FROM payment WHERE PaymentStatus='Success' $condition GROUP BY DATE_FORMAT(PaymentDate,'%Y-%m') ORDER BY PaymentDate");
while($r=mysqli_fetch_assoc($q)){ $months[]=$r['m']; $revenues[]=$r['t']; }

/* TOP PG */
$pgNames=[]; $pgRevenue=[];
$q=mysqli_query($con,"SELECT p.PGName, SUM(pay.Amount) t FROM payment pay JOIN pgdetail p ON pay.PGId=p.PGId WHERE pay.PaymentStatus='Success' GROUP BY pay.PGId ORDER BY t DESC LIMIT 5");
while($r=mysqli_fetch_assoc($q)){ $pgNames[]=$r['PGName']; $pgRevenue[]=$r['t']; }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body {
            margin: 0; padding-bottom: 50px;
            background: linear-gradient(-45deg,#1e3c72,#2a5298,#2c5364);
            min-height: 100vh; font-family: 'Segoe UI', sans-serif;
        }

        /* Fixed Chart Size Fix */
        .chart-container {
            position: relative;
            height: 300px; /* Force uniform height */
            width: 100%;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
        }

        .square-card {
            background: white; padding: 20px; border-radius: 12px;
            text-align: center; box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            transition: 0.3s;
        }
        .square-card:hover { transform: translateY(-5px); }
        .square-card h2 { font-weight: 700; color: #1e3c72; font-size: 1.8rem; margin: 0; }
        .square-card p { color: #666; margin: 0; font-size: 0.9rem; }

        .chart-box {
            background: white; padding: 20px; border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,.2); height: 100%;
        }

        .filter-bar {
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(5px);
            padding: 20px; border-radius: 15px;
            border: 1px solid rgba(255,255,255,0.2);
        }
    </style>
</head>
<body>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="text-white">📊 Admin Analytics</h2>
        <div>
            <a href="export_excel.php" class="btn btn-sm btn-success me-2">Excel</a>
            <a href="export_pdf.php" class="btn btn-sm btn-danger">PDF</a>
        </div>
    </div>

    <form method="GET" class="filter-bar row g-3 align-items-end mb-5">
        <div class="col-md-3">
            <label class="text-white small mb-1">Start Date</label>
            <input type="date" name="start_date" class="form-control" required>
        </div>
        <div class="col-md-3">
            <label class="text-white small mb-1">End Date</label>
            <input type="date" name="end_date" class="form-control" required>
        </div>
        <div class="col-md-2">
            <button class="btn btn-warning w-100 fw-bold">Apply Filter</button>
        </div>
    </form>

    <div class="dashboard-grid mb-5">
        <div class="square-card"><h2><?= $totalUsers ?></h2><p>Users</p></div>
        <div class="square-card"><h2><?= $totalOwners ?></h2><p>Owners</p></div>
        <div class="square-card"><h2><?= $totalPGs ?></h2><p>PGs</p></div>
        <div class="square-card"><h2><?= $totalRooms ?></h2><p>Rooms</p></div>
        <div class="square-card"><h2><?= $totalBookings ?></h2><p>Bookings</p></div>
        <div class="square-card"><h2>₹<?= number_format($totalRevenue) ?></h2><p>Revenue</p></div>
    </div>

    <div class="row g-4">
        <div class="col-lg-6 col-md-12">
            <div class="chart-box">
                <div class="chart-container"><canvas id="bar"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6 col-md-12">
            <div class="chart-box">
                <div class="chart-container"><canvas id="pie"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="chart-box">
                <div class="chart-container"><canvas id="pay"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="chart-box">
                <div class="chart-container"><canvas id="book"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4 col-md-12">
            <div class="chart-box">
                <div class="chart-container"><canvas id="pg"></canvas></div>
            </div>
        </div>
        <div class="col-12">
            <div class="chart-box">
                <div class="chart-container" style="height: 350px;"><canvas id="rev"></canvas></div>
            </div>
        </div>
    </div>
</div>

<script>
// Chart Settings for better fit
const opt = (title) => ({
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { position: 'bottom' },
        title: { display: true, text: title, font: { size: 14 } }
    }
});

new Chart(document.getElementById('bar'), {
    type: 'bar',
    data: {
        labels: ['Users','Owners','PG','Rooms','Bookings'],
        datasets: [{ data: [<?= "$totalUsers,$totalOwners,$totalPGs,$totalRooms,$totalBookings" ?>], backgroundColor: ['#6366f1','#0ea5e9','#22c55e','#f97316','#8b5cf6'] }]
    },
    options: opt('📊 System Overview')
});

new Chart(document.getElementById('pie'), {
    type: 'pie',
    data: {
        labels: ['Booked','Available'],
        datasets: [{ data: [<?= "$bookedRooms,$availableRooms" ?>], backgroundColor: ['#ef4444','#22c55e'] }]
    },
    options: opt('🏠 Room Occupancy')
});

new Chart(document.getElementById('pay'), {
    type: 'doughnut',
    data: {
        labels: ['Success','Pending','Failed'],
        datasets: [{ data: [<?= "$success,$pending,$failed" ?>], backgroundColor: ['#22c55e','#f59e0b','#ef4444'] }]
    },
    options: opt('💳 Payment Status')
});

new Chart(document.getElementById('book'), {
    type: 'polarArea',
    data: {
        labels: ['Cancelled','Active'],
        datasets: [{ data: [<?= "$cancelled,".($totalBookings-$cancelled) ?>], backgroundColor: ['#ef4444','#3b82f6'] }]
    },
    options: opt('📦 Booking Status')
});

new Chart(document.getElementById('rev'), {
    type: 'line',
    data: {
        labels: <?= json_encode($months) ?>,
        datasets: [{ label: 'Revenue', data: <?= json_encode($revenues) ?>, borderColor: '#16a34a', fill: true, backgroundColor: 'rgba(22,163,74,0.1)', tension: 0.4 }]
    },
    options: opt('📈 Monthly Revenue Trend')
});

new Chart(document.getElementById('pg'), {
    type: 'bar',
    data: {
        labels: <?= json_encode($pgNames) ?>,
        datasets: [{ label: 'Revenue', data: <?= json_encode($pgRevenue) ?>, backgroundColor: '#3b82f6' }]
    },
    options: opt('🏆 Top Performing PGs')
});
</script>

</body>
</html>