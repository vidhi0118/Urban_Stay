<?php
session_start();
if (!isset($_SESSION['owner_id'])) {
    header("Location: owner_login.php");
    exit();
}
$con = mysqli_connect("localhost", "root", "", "pro1");
if(!$con){ die("Database connection failed"); }

$ownerId = $_SESSION['owner_id'];
$page = $_GET['page'] ?? 'dashboard';

/* ================= ACTIONS & LOGIC ================= */

// 1. ADD NEW PG LOGIC
if(isset($_POST['add_pg'])){
    $pgname = mysqli_real_escape_string($con, $_POST['pgname']);
    $pgtype = mysqli_real_escape_string($con, $_POST['pgtype'] ?? '');
    $address = mysqli_real_escape_string($con, $_POST['address'] ?? '');
    $city = mysqli_real_escape_string($con, $_POST['city']);
    $state = mysqli_real_escape_string($con, $_POST['state'] ?? '');
    $pincode = mysqli_real_escape_string($con, $_POST['pincode'] ?? '');
    $facilities = mysqli_real_escape_string($con, $_POST['facilities'] ?? '');
    $image = $_FILES['image']['name'] ?? '';
    $tmp = $_FILES['image']['tmp_name'] ?? '';

    if(!empty($image)){
        if(!is_dir("uploads/pg")){ mkdir("uploads/pg",0777,true); }
        move_uploaded_file($tmp,"uploads/pg/".$image);
    }

    mysqli_query($con,"INSERT INTO pgdetail (OwnerId, PGName, PGType, Address, City, State, Pincode, Facilities, Image)
          VALUES ('$ownerId','$pgname','$pgtype','$address','$city','$state','$pincode','$facilities','$image')");
    echo "<script>alert('PG Added Successfully!'); window.location='owner_dashboard.php?page=pg';</script>";
}

// 2. ADD ROOM LOGIC
if(isset($_POST['add_room'])){
    $pgid = $_POST['pgid'];
    $roomno = $_POST['roomno'];
    $amount = $_POST['amount'];
    $r_image = $_FILES['r_image']['name'];
    $r_tmp = $_FILES['r_image']['tmp_name'];

    if(!is_dir("uploads/rooms")){ mkdir("uploads/rooms",0777,true); }
    move_uploaded_file($r_tmp,"uploads/rooms/".$r_image);

    mysqli_query($con,"INSERT INTO room (PGId,RoomNo,Amount,Image,Availability) VALUES ('$pgid','$roomno','$amount','$r_image','Available')");
    echo "<script>alert('Room Added!'); window.location='owner_dashboard.php?page=rooms&pgid=$pgid&action=view';</script>";
}

// 3. CANCEL BOOKING
if (isset($_GET['cancel'])) {
    $id = $_GET['cancel'];
    mysqli_query($con,"UPDATE booking SET Status='cancelled' WHERE BookingId='$id'");
    header("Location: owner_dashboard.php?page=bookings");
}

/* ================= DATA COUNTS ================= */
$totalPG = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) as total FROM pgdetail WHERE OwnerId='$ownerId'"))['total'];
$totalRooms = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) as total FROM room r JOIN pgdetail p ON r.PGId=p.PGId WHERE p.OwnerId='$ownerId'"))['total'];
$occupied = mysqli_fetch_assoc(mysqli_query($con,"SELECT COUNT(*) as total FROM room r JOIN pgdetail p ON r.PGId=p.PGId WHERE p.OwnerId='$ownerId' AND r.Availability='Booked'"))['total'];
$available = $totalRooms - $occupied;
$earnings = mysqli_fetch_assoc(mysqli_query($con,"SELECT SUM(Amount) as total FROM payment p JOIN pgdetail pg ON p.PGId=pg.PGId WHERE pg.OwnerId='$ownerId' AND PaymentStatus='Success'"))['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard | PG Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --primary: #4f46e5; --dark: #0f172a; --light: #f8fafc; }
        body { background-color: var(--light); font-family: 'Inter', sans-serif; overflow-x: hidden; }

        /* Sidebar */
        .sidebar { width: 250px; height: 100vh; background: var(--dark); position: fixed; color: white; z-index: 1000; }
        .sidebar-brand { padding: 30px 20px; font-weight: 800; font-size: 20px; border-bottom: 1px solid rgba(255,255,255,0.1); text-align: center; color: var(--primary); }
        .sidebar a { display: flex; align-items: center; color: #94a3b8; padding: 14px 25px; text-decoration: none; transition: 0.3s; font-weight: 500; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.05); color: white; border-left: 4px solid var(--primary); }
        .sidebar a i { margin-right: 12px; width: 20px; text-align: center; }

        /* Main Content */
        .main { margin-left: 250px; padding: 40px; animation: slideUp 0.6s ease-out; }
        @keyframes slideUp { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }

        .data-card { background: white; border-radius: 16px; padding: 30px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); border: none; margin-bottom: 20px; }
        .card-box { background: white; padding: 25px; border-radius: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); text-align: center; transition: 0.3s; }
        .card-box:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.05); }
        .card-box h6 { color: #64748b; font-size: 13px; font-weight: 600; text-transform: uppercase; }
        
        .chart-container { background: white; padding: 25px; border-radius: 16px; margin: 30px auto; max-width: 500px; height: 320px; box-shadow: 0 4px 10px rgba(0,0,0,0.03); }
        .form-control { border-radius: 10px; padding: 12px; border: 1px solid #e2e8f0; margin-bottom: 15px; background: #fdfdfd; }
        .btn-primary { background: var(--primary); border: none; border-radius: 10px; padding: 12px 25px; font-weight: 600; }
        .btn-primary:hover { background: #4338ca; }
        .table thead th { background: #f8fafc; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 0.5px; border: none; padding: 15px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">OWNER PANEL</div>
    <a href="?page=dashboard" class="<?= $page=='dashboard'?'active':'' ?>"><i class="fas fa-chart-pie"></i> Dashboard</a>
    <a href="?page=pg" class="<?= $page=='pg'?'active':'' ?>"><i class="fas fa-city"></i> My PG</a>
    <a href="?page=add_pg" class="<?= $page=='add_pg'?'active':'' ?>"><i class="fas fa-plus-circle"></i> Add PG</a>
    <a href="?page=bookings" class="<?= $page=='bookings'?'active':'' ?>"><i class="fas fa-clipboard-list"></i> Bookings</a>
    <a href="?page=users" class="<?= $page=='users'?'active':'' ?>"><i class="fas fa-user-friends"></i> Tenants</a>
    <a href="?page=payment" class="<?= $page=='payment'?'active':'' ?>"><i class="fas fa-credit-card"></i> Payments</a>
    <a href="?page=profile" class="<?= $page=='profile'?'active':'' ?>"><i class="fas fa-id-card"></i> Profile</a>
    <a href="logout.php" style="color:#ef4444; margin-top:20px;"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main">

    <?php if($page=='dashboard'){ ?>
        <h4 class="mb-4 fw-bold">System Overview</h4>
        <div class="row g-4">
            <div class="col-md-3"><div class="card-box"><h6>Total PG</h6><h3><?= $totalPG ?></h3></div></div>
            <div class="col-md-3"><div class="card-box"><h6>Total Rooms</h6><h3><?= $totalRooms ?></h3></div></div>
            <div class="col-md-3"><div class="card-box"><h6>Occupied</h6><h3><?= $occupied ?></h3></div></div>
            <div class="col-md-3"><div class="card-box"><h6>Earnings</h6><h3>₹<?= number_format($earnings) ?></h3></div></div>
        </div>
        <div class="chart-container">
            <h6 class="text-center text-muted mb-3">Room Occupancy Analysis</h6>
            <canvas id="chart"></canvas>
        </div>
        <script>
            new Chart(document.getElementById('chart'), {
                type: 'doughnut',
                data: {
                    labels: ['Occupied', 'Available'],
                    datasets: [{ data: [<?= $occupied ?>, <?= $available ?>], backgroundColor: ['#4f46e5', '#e2e8f0'], hoverOffset: 4, borderWidth: 0 }]
                },
                options: { maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
            });
        </script>
    <?php } ?>

    <?php if($page=='add_pg'){ ?>
        <div class="row justify-content-center">
            <div class="col-md-10 col-lg-8">
                <div class="data-card">
                    <h4 class="mb-4 text-center fw-bold">Register New PG</h4>
                    <form method="post" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-6"><input type="text" name="pgname" placeholder="PG Name" required class="form-control"></div>
                            <div class="col-md-6">
                                <select name="pgtype" class="form-control">
                                    <option value="">Select PG Type</option>
                                    <option value="Boys">Boys</option>
                                    <option value="Girls">Girls</option>
                                    <option value="Co-ed">Co-ed</option>
                                </select>
                            </div>
                            <div class="col-12"><input type="text" name="address" placeholder="Full Address" class="form-control"></div>
                            <div class="col-md-4"><input type="text" name="city" placeholder="City" required class="form-control"></div>
                            <div class="col-md-4"><input type="text" name="state" placeholder="State" class="form-control"></div>
                            <div class="col-md-4"><input type="text" name="pincode" placeholder="Pincode" class="form-control"></div>
                            <div class="col-12"><input type="text" name="facilities" placeholder="Facilities (e.g. WiFi, AC, Food)" class="form-control"></div>
                            <div class="col-12"><label class="small text-muted">PG Image</label><input type="file" name="image" class="form-control"></div>
                        </div>
                        <button name="add_pg" class="btn btn-primary w-100 shadow-sm mt-3">Submit Property</button>
                    </form>
                </div>
            </div>
        </div>
    <?php } ?>

    <?php if($page=='pg'){ 
        $pgs=mysqli_query($con,"SELECT * FROM pgdetail WHERE OwnerId='$ownerId'"); ?>
        <h4 class="mb-4 fw-bold">Your Properties</h4>
        <div class="row">
            <?php while($pg=mysqli_fetch_assoc($pgs)){ ?>
                <div class="col-md-4 mb-4">
                    <div class="card border-0 shadow-sm overflow-hidden" style="border-radius:16px;">
                        <img src="uploads/pg/<?= $pg['Image']; ?>" class="w-100" style="height:200px; object-fit:cover;">
                        <div class="p-3">
                            <h5 class="fw-bold mb-1"><?= $pg['PGName']; ?></h5>
                            <p class="text-muted small mb-3"><i class="fas fa-map-marker-alt me-1"></i> <?= $pg['City']; ?></p>
                            <a href="?page=rooms&pgid=<?= $pg['PGId']; ?>&action=view" class="btn btn-primary btn-sm w-100 rounded-pill">Manage Rooms</a>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>

    <?php if($page=='rooms'){ 
        $pgid = $_GET['pgid']; $action = $_GET['action'] ?? 'view';
        if($action == 'add'){ ?>
            <div class="data-card mx-auto" style="max-width:500px;">
                <h4 class="mb-4 fw-bold text-center">Add Room to PG</h4>
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="pgid" value="<?= $pgid ?>">
                    <input type="text" name="roomno" placeholder="Room Number/Name" class="form-control" required>
                    <input type="number" name="amount" placeholder="Monthly Rent (₹)" class="form-control" required>
                    <label class="small text-muted">Room Image</label>
                    <input type="file" name="r_image" class="form-control" required>
                    <button name="add_room" class="btn btn-primary w-100 mt-2">Save Room</button>
                </form>
            </div>
        <?php } else {
            $rooms=mysqli_query($con,"SELECT * FROM room WHERE PGId='$pgid'"); ?>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold m-0">Room Inventory</h4>
                <a href="?page=rooms&pgid=<?= $pgid ?>&action=add" class="btn btn-primary btn-sm">Add New Room</a>
            </div>
            <div class="row">
                <?php while($r=mysqli_fetch_assoc($rooms)){ ?>
                    <div class="col-md-3 mb-4">
                        <div class="card p-2 border-0 shadow-sm text-center" style="border-radius:12px;">
                            <img src="uploads/rooms/<?= $r['Image']; ?>" class="rounded mb-2" style="height:140px; object-fit:cover;">
                            <h6 class="mb-1 fw-bold">Room <?= $r['RoomNo']; ?></h6>
                            <p class="text-primary fw-bold mb-2">₹<?= $r['Amount']; ?></p>
                            <span class="badge bg-<?= ($r['Availability']=='Available')?'success-subtle text-success':'danger-subtle text-danger'; ?>"><?= $r['Availability']; ?></span>
                        </div>
                    </div>
                <?php } ?>
            </div>
    <?php } } ?>

    <?php if($page=='bookings'){ 
        $q=mysqli_query($con,"SELECT b.*, r.RoomNo, p.PGName FROM booking b JOIN room r ON b.RoomId=r.RoomId JOIN pgdetail p ON b.PGId=p.PGId WHERE p.OwnerId='$ownerId'"); ?>
        <div class="data-card">
            <h4 class="mb-4 fw-bold">Recent Bookings</h4>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead><tr><th>PG Property</th><th>Room</th><th>Status</th><th>Payment</th><th>Action</th></tr></thead>
                    <tbody>
                        <?php while($b=mysqli_fetch_assoc($q)){ ?>
                        <tr>
                            <td class="fw-bold"><?= $b['PGName']; ?></td>
                            <td><?= $b['RoomNo']; ?></td>
                            <td><span class="badge bg-light text-dark border"><?= $b['Status']; ?></span></td>
                            <td><?= $b['PaymentStatus'] ?? 'Pending'; ?></td>
                            <td><a href="?cancel=<?= $b['BookingId']; ?>" class="btn btn-outline-danger btn-sm rounded-pill" onclick="return confirm('Cancel booking?')">Cancel</a></td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php } ?>

    <?php if($page=='users'){ 
        $q=mysqli_query($con,"SELECT rg.Name, rg.Email, rm.RoomNo, pg.PGName FROM regi rg JOIN booking b ON rg.Email=b.UserEmail JOIN room rm ON b.RoomId=rm.RoomId JOIN pgdetail pg ON b.PGId=pg.PGId WHERE pg.OwnerId='$ownerId'"); ?>
        <div class="data-card">
            <h4 class="mb-4 fw-bold">Active Tenants</h4>
            <table class="table">
                <thead><tr><th>Name</th><th>Email</th><th>Room</th><th>PG Name</th></tr></thead>
                <tbody>
                    <?php while($u=mysqli_fetch_assoc($q)){ ?>
                    <tr><td class="fw-bold"><?= $u['Name']; ?></td><td><?= $u['Email']; ?></td><td>Room <?= $u['RoomNo']; ?></td><td><?= $u['PGName']; ?></td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>

    <?php if($page=='payment'){ 
        $q=mysqli_query($con,"SELECT p.*, pg.PGName, r.RoomNo FROM payment p JOIN pgdetail pg ON p.PGId=pg.PGId JOIN room r ON p.RoomId=r.RoomId WHERE pg.OwnerId='$ownerId' ORDER BY p.PaymentDate DESC"); ?>
        <div class="data-card">
            <h4 class="mb-4 fw-bold">Payment History</h4>
            <table class="table">
                <thead><tr><th>Property</th><th>Room</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead>
                <tbody>
                    <?php while($p=mysqli_fetch_assoc($q)){ ?>
                    <tr><td><?= $p['PGName']; ?></td><td><?= $p['RoomNo']; ?></td><td class="text-success fw-bold">₹<?= number_format($p['Amount']); ?></td><td><span class="badge bg-success-subtle text-success"><?= $p['PaymentStatus']; ?></span></td><td class="text-muted small"><?= $p['PaymentDate']; ?></td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    <?php } ?>

    <?php if($page=='profile'){ 
        $owner=mysqli_fetch_assoc(mysqli_query($con,"SELECT * FROM owner WHERE OwnerId='$ownerId'")); ?>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="data-card">
                    <h4 class="mb-4 fw-bold text-center">My Profile</h4>
                    <form method="post">
                        <label class="small fw-bold text-muted">Full Name</label>
                        <input type="text" name="name" value="<?= $owner['Name']; ?>" class="form-control">
                        <label class="small fw-bold text-muted">Email</label>
                        <input type="email" name="email" value="<?= $owner['Email']; ?>" class="form-control">
                        <label class="small fw-bold text-muted">Phone Number</label>
                        <input type="text" name="phone" value="<?= $owner['MobileNo']; ?>" class="form-control">
                        <button class="btn btn-primary w-100 mt-2" name="update_profile">Update Account</button>
                    </form>
                </div>
            </div>
        </div>
    <?php } ?>

</div>
</body>
</html>