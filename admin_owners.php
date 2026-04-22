<?php
session_start();

$con = mysqli_connect("localhost","root","","pro1");
if(!$con){
  die("Database connection failed");
}

/* ===== ACTION HANDLER ===== */
if(isset($_GET['action'], $_GET['email'])){
  $email  = mysqli_real_escape_string($con, $_GET['email']);
  $action = $_GET['action'];

  if($action == 'approve'){
    mysqli_query($con,"UPDATE owner SET Status='approved' WHERE Email='$email'");
  }
  if($action == 'block'){
    mysqli_query($con,"UPDATE owner SET Status='blocked' WHERE Email='$email'");
  }
  if($action == 'unblock'){
    mysqli_query($con,"UPDATE owner SET Status='approved' WHERE Email='$email'");
  }

  header("Location: admin_owners.php");
  exit();
}

$owners = mysqli_query($con,"SELECT * FROM owner ORDER BY Email ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Owner Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f3f6f9;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            color: #333;
        }

        .container {
            max-width: 1200px;
        }

        /* Page Heading */
        .page-header {
            background: #fff;
            padding: 20px 30px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        /* Modern Table Card */
        .table-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            padding: 20px;
            border: none;
        }

        .table thead th {
            background-color: #f8f9fa;
            color: #7e8299;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
            border-bottom: 1px solid #f1f1f4;
            padding: 15px;
        }

        .table tbody td {
            padding: 15px;
            border-bottom: 1px solid #f1f1f4;
            vertical-align: middle;
        }

        /* Status Badges */
        .badge-status {
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .bg-approved { background-color: #e8fff3; color: #50cd89; }
        .bg-pending { background-color: #fff8dd; color: #ffc700; }
        .bg-blocked { background-color: #fff5f8; color: #f1416c; }

        /* Images */
        .owner-img {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            object-fit: cover;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        /* Buttons */
        .btn-action {
            font-weight: 600;
            font-size: 12px;
            border-radius: 8px;
            padding: 6px 12px;
            transition: 0.2s;
        }

        .btn-view-id {
            background: #f1f4ff;
            color: #3e97ff;
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .btn-view-id:hover { background: #3e97ff; color: #fff; }
    </style>
</head>

<body class="py-5">

<div class="container">

    <div class="page-header">
        <h4 class="m-0">🏠 Owner Management</h4>
        <span class="text-muted small">Total Records: <?php echo mysqli_num_rows($owners); ?></span>
    </div>

    <div class="table-card">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Owner Info</th>
                        <th>Mobile</th>
                        <th>Photo</th>
                        <th>ID Proof</th>
                        <th>Status</th>
                        <th>Properties</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($o = mysqli_fetch_assoc($owners)){ ?>
                    <tr>
                        <td>
                            <div class="fw-bold text-dark"><?php echo htmlspecialchars($o['Name']); ?></div>
                            <div class="text-muted small"><?php echo htmlspecialchars($o['Email']); ?></div>
                        </td>

                        <td><span class="text-muted small"><?php echo htmlspecialchars($o['MobileNo']); ?></span></td>

                        <td>
                            <?php if(!empty($o['Photo'])){ ?>
                                <img src="../uploads/users/<?php echo htmlspecialchars($o['Photo']); ?>" class="owner-img">
                            <?php } else { ?>
                                <div class="owner-img bg-light d-flex align-items-center justify-content-center text-muted small">N/A</div>
                            <?php } ?>
                        </td>

                        <td>
                            <?php if(!empty($o['IdProof'])){ ?>
                                <a href="../uploads/ids/<?php echo htmlspecialchars($o['IdProof']); ?>" target="_blank" class="btn-view-id">View ID</a>
                            <?php } else { ?>
                                <span class="text-muted small">Missing</span>
                            <?php } ?>
                        </td>

                        <td>
                            <?php if($o['Status']=='approved'){ ?>
                                <span class="badge-status bg-approved">Approved</span>
                            <?php } elseif($o['Status']=='blocked'){ ?>
                                <span class="badge-status bg-blocked">Blocked</span>
                            <?php } else { ?>
                                <span class="badge-status bg-pending">Pending</span>
                            <?php } ?>
                        </td>

                        <td>
                            <a href="view_owner_pg.php?email=<?php echo urlencode($o['Email']); ?>" class="btn btn-sm btn-outline-primary btn-action">
                                View PGs
                            </a>
                        </td>

                        <td class="text-end">
                            <?php if($o['Status']=='pending'){ ?>
                                <a href="?action=approve&email=<?php echo urlencode($o['Email']); ?>" class="btn btn-sm btn-success btn-action">Approve</a>
                            <?php } ?>

                            <?php if($o['Status']=='approved'){ ?>
                                <a href="?action=block&email=<?php echo urlencode($o['Email']); ?>" class="btn btn-sm btn-danger btn-action" onclick="return confirm('Block this owner?');">Block</a>
                            <?php } ?>

                            <?php if($o['Status']=='blocked'){ ?>
                                <a href="?action=unblock&email=<?php echo urlencode($o['Email']); ?>" class="btn btn-sm btn-warning btn-action">Unblock</a>
                            <?php } ?>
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