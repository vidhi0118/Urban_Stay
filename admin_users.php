<?php
session_start();

/* 🔐 ADMIN CHECK (optional) */
// if(!isset($_SESSION['admin_id'])){ header("Location: admin_login.php"); exit(); }

$con = mysqli_connect("localhost","root","","pro1");
if(!$con){
    die("Database connection failed");
}

/* ===== ACTION HANDLER ===== */
if(isset($_GET['action'], $_GET['email'])){
    $email  = mysqli_real_escape_string($con, $_GET['email']);
    $action = $_GET['action'];

    if($action == 'approve'){
        mysqli_query($con,"UPDATE regi SET Status='approved' WHERE Email='$email'");
    }
    if($action == 'block'){
        mysqli_query($con,"UPDATE regi SET Status='blocked' WHERE Email='$email'");
    }
    if($action == 'unblock'){
        mysqli_query($con,"UPDATE regi SET Status='approved' WHERE Email='$email'");
    }

    header("Location: admin_users.php");
    exit();
}

/* ===== FETCH USERS ===== */
$users = mysqli_query($con,"SELECT * FROM regi ORDER BY CreatedAt DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | User Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../bootstrap.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f3f4f6;
            padding-top: 50px;
            /* GLOBAL FONT SIZE INCREASE */
            font-size: 18px; 
        }

        .main-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            border: none;
            overflow: hidden;
        }

        .table thead th {
            background-color: #1e293b;
            color: #ffffff;
            text-transform: uppercase;
            font-size: 15px;
            letter-spacing: 1px;
            padding: 20px;
            border: none;
        }

        .table tbody td {
            padding: 25px 20px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        /* PHOTO STYLING */
        .user-img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 50%;
            border: 3px solid #e2e8f0;
            background-color: #f8fafc;
        }

        /* TEXT SIZES */
        .user-name {
            font-size: 22px; /* Large enough to recognize easily */
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 2px;
            display: block;
        }

        .user-email {
            font-size: 16px;
            color: #64748b;
        }

        .mobile-no {
            font-weight: 600;
            font-size: 19px;
            color: #334155;
        }

        /* STATUS BADGES */
        .status-pill {
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .pill-approved { background: #dcfce7; color: #166534; }
        .pill-blocked { background: #fee2e2; color: #991b1b; }
        .pill-pending { background: #fef3c7; color: #92400e; }

        /* BUTTONS */
        .btn-custom {
            padding: 10px 20px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            transition: 0.2s;
        }
    </style>
</head>
<body>

<div class="container-fluid px-5">
    <div class="main-card">
        <div class="p-4 border-bottom bg-white">
            <h2 class="m-0 fw-bold">👤 User Management</h2>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="text-center">Photo</th>
                        <th>User Info</th>
                        <th>Contact</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($u = mysqli_fetch_assoc($users)){ ?>
                    <tr>
                        <td class="text-center" style="width: 150px;">
                            <?php 
                                // Image path check
                                $img = !empty($u['Image']) ? $u['Image'] : 'default.png';
                                $path = "../uploads/users/" . $img;
                            ?>
                            <img src="<?php echo $path; ?>" 
                                 class="user-img" 
                                 alt="Profile"
                                 onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($u['Name']); ?>&size=100&background=random'">
                        </td>
                        <td>
                            <span class="user-name"><?php echo htmlspecialchars($u['Name']); ?></span>
                            <span class="user-email"><?php echo htmlspecialchars($u['Email']); ?></span>
                        </td>
                        <td>
                            <span class="mobile-no"><?php echo htmlspecialchars($u['MobileNo']); ?></span>
                        </td>
                        <td>
                            <?php if($u['Status']=='approved'){ ?>
                                <span class="status-pill pill-approved">Approved</span>
                            <?php } elseif($u['Status']=='blocked'){ ?>
                                <span class="status-pill pill-blocked">Blocked</span>
                            <?php } else { ?>
                                <span class="status-pill pill-pending">Pending</span>
                            <?php } ?>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <?php if($u['Status']=='pending'){ ?>
                                    <a href="?action=approve&email=<?php echo urlencode($u['Email']); ?>"
                                       class="btn btn-custom btn-success">Approve</a>
                                <?php } ?>

                                <?php if($u['Status']=='approved'){ ?>
                                    <a href="?action=block&email=<?php echo urlencode($u['Email']); ?>"
                                       class="btn btn-custom btn-danger"
                                       onclick="return confirm('Are you sure you want to block this user?');">Block</a>
                                <?php } ?>

                                <?php if($u['Status']=='blocked'){ ?>
                                    <a href="?action=unblock&email=<?php echo urlencode($u['Email']); ?>"
                                       class="btn btn-custom btn-warning">Unblock</a>
                                <?php } ?>
                            </div>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>