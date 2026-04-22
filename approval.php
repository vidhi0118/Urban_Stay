<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "pro1");
if (!$con) {
    die("Database connection failed");
}

/* APPROVE USER  */
if (isset($_POST['approve'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    mysqli_query($con, "UPDATE regi SET Status='approved' WHERE Email='$email'");
    echo "<script>alert('User approved successfully'); window.location='approval.php';</script>";
    exit;
}

/* MOVE TO PENDING */
if (isset($_POST['reject'])) {
    $email = mysqli_real_escape_string($con, $_POST['email']);
    mysqli_query($con, "UPDATE regi SET Status='pending' WHERE Email='$email'");
    echo "<script>alert('User moved to pending list'); window.location='pending.php';</script>";
    exit;
}

/* FETCH APPROVED USERS */
$res = mysqli_query($con, "SELECT * FROM regi WHERE Status='approved'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Approved Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background-color: #f0f2f5; /* Light grey-blue background */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #444;
            padding-top: 40px;
        }

        .main-card {
            background: #ffffff;
            border-radius: 15px;
            border: none;
            box-shadow: 0 8px 30px rgba(0,0,0,0.05);
            padding: 30px;
            margin-bottom: 50px;
        }

        h1 {
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 30px;
            text-align: center;
        }

        /* Nav Link Styling */
        .nav-custom {
            background: #fff;
            padding: 10px;
            border-radius: 50px;
            display: inline-flex;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 40px;
        }

        .nav-custom a {
            padding: 8px 25px;
            text-decoration: none;
            color: #666;
            border-radius: 50px;
            transition: 0.3s;
            font-weight: 600;
        }

        .nav-custom a.active {
            background: #0d6efd;
            color: #fff;
        }

        .nav-custom a:hover:not(.active) {
            background: #f8f9fa;
            color: #0d6efd;
        }

        /* Table Styling */
        .table {
            border-collapse: separate;
            border-spacing: 0 10px;
            background: transparent;
        }

        .table thead th {
            background-color: transparent !important;
            color: #888;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
            border: none;
            padding: 15px;
        }

        .table tbody tr {
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0,0,0,0.02);
            transition: transform 0.2s;
        }

        .table tbody tr:hover {
            transform: scale(1.01);
            background-color: #f9fbff;
        }

        .table tbody td {
            padding: 20px 15px;
            vertical-align: middle;
            border: none;
            border-top: 1px solid #f1f1f1;
            border-bottom: 1px solid #f1f1f1;
        }

        .table tbody td:first-child { border-left: 1px solid #f1f1f1; border-radius: 10px 0 0 10px; }
        .table tbody td:last-child { border-right: 1px solid #f1f1f1; border-radius: 0 10px 10px 0; }

        /* User Image */
        .user-img {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid #fff;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        /* Badge/Status */
        .badge-id {
            background: #eef2ff;
            color: #4f46e5;
            padding: 5px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
        }

        .badge-id:hover {
            background: #4f46e5;
            color: #fff;
        }

        .btn-reject {
            background: #fff5f5;
            color: #e53e3e;
            border: 1px solid #feb2b2;
            font-weight: 600;
            padding: 6px 15px;
            border-radius: 8px;
            transition: 0.2s;
        }

        .btn-reject:hover {
            background: #e53e3e;
            color: #fff;
        }
    </style>
</head>

<body>

<div class="container text-center">

    <div class="nav-custom">
        <a href="approval.php" class="active">Approved List</a>
        <a href="pending.php">Pending Queue</a>
    </div>

    <div class="main-card">
        <h1>Approved Users</h1>
        <p class="text-muted mb-4">Manage and monitor your verified user database</p>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>User Name</th>
                        <th>Contact Info</th>
                        <th>Gender</th>
                        <th>Verification</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (mysqli_num_rows($res) > 0) { ?>
                        <?php while ($row = mysqli_fetch_assoc($res)) { ?>
                            <tr>
                                <td>
                                    <?php if (!empty($row['Photo'])) { ?>
                                        <img src="../uploads/users/<?php echo $row['Photo']; ?>" class="user-img">
                                    <?php } else { ?>
                                        <div class="user-img d-flex align-items-center justify-content-center bg-light text-muted" style="font-size: 10px;">No Pic</div>
                                    <?php } ?>
                                </td>

                                <td class="fw-bold text-dark"><?php echo $row['Name']; ?></td>
                                
                                <td class="text-start">
                                    <div class="small">📧 <?php echo $row['Email']; ?></div>
                                    <div class="small text-muted">📱 <?php echo $row['MobileNo']; ?></div>
                                </td>

                                <td><span class="text-capitalize"><?php echo $row['Gender']; ?></span></td>

                                <td>
                                    <?php if (!empty($row['IdProof'])) { ?>
                                        <a href="../uploads/users/<?php echo $row['IdProof']; ?>" target="_blank" class="badge-id">View ID</a>
                                    <?php } else { echo "None"; } ?>
                                </td>

                                <td>
                                    <form method="post" onsubmit="return confirm('Move this user back to pending?');">
                                        <input type="hidden" name="email" value="<?php echo $row['Email']; ?>">
                                        <button type="submit" name="reject" class="btn btn-reject btn-sm">
                                            Reject 
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr><td colspan="6" class="py-5 text-muted">No approved users found in the system.</td></tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>