<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "pro1");

if (!$con) {
    die("Database connection failed");
}

// Fetch all owners
$result = mysqli_query($con, "SELECT * FROM owner ORDER BY CreatedAt DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin | Owner Approval</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../bootstrap.min.css">

    <style>
        :root {
            --primary: #4338ca;
            --bg: #f1f5f9;
            --text-dark: #0f172a;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg);
            color: var(--text-dark);
            font-size: 17px; /* Increased readability */
            padding-bottom: 50px;
        }

        .admin-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-top: 40px;
            border: none;
        }

        .card-header {
            background: white;
            padding: 25px;
            border-bottom: 2px solid #f1f5f9;
        }

        .card-header h3 {
            font-weight: 700;
            margin: 0;
            color: var(--primary);
            font-size: 24px;
        }

        /* Table Styling */
        .table thead th {
            background-color: #1e293b;
            color: #ffffff;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            padding: 15px 20px;
            border: none;
        }

        .table tbody td {
            padding: 20px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
        }

        /* Info Text */
        .owner-name {
            font-weight: 700;
            font-size: 19px;
            display: block;
            color: #1e293b;
        }

        .owner-email {
            font-size: 14px;
            color: #64748b;
        }

        /* Photo & Document Previews */
        .img-preview {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            transition: transform 0.2s;
            cursor: pointer;
        }

        .img-preview:hover {
            transform: scale(1.1);
        }

        .doc-link {
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            color: var(--primary);
            background: #eef2ff;
            padding: 5px 10px;
            border-radius: 5px;
        }

        /* Status Badges */
        .badge-custom {
            padding: 8px 12px;
            font-weight: 700;
            font-size: 12px;
            border-radius: 6px;
            text-transform: uppercase;
        }

        /* Buttons */
        .btn-action {
            font-weight: 600;
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
        }

        .empty-row {
            padding: 40px;
            text-align: center;
            color: #94a3b8;
        }
    </style>
</head>

<body>

<div class="container-fluid px-5">
    <div class="admin-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3>🏢 PG Owner Approval Panel</h3>
            <span class="badge bg-primary px-3 py-2">Records: <?= mysqli_num_rows($result); ?></span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Owner Details</th>
                        <th>Contact</th>
                        <th>Photo</th>
                        <th>ID Proof</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $i = 1; 
                    if(mysqli_num_rows($result) > 0) {
                        while ($row = mysqli_fetch_assoc($result)) { 
                    ?>
                    <tr>
                        <td><span class="text-muted"><?= $i++; ?></span></td>
                        <td>
                            <span class="owner-name"><?= htmlspecialchars($row['Name']); ?></span>
                            <span class="owner-email"><?= htmlspecialchars($row['Email']); ?></span>
                        </td>
                        <td>
                            <span class="fw-bold text-dark"><?= htmlspecialchars($row['MobileNo']); ?></span>
                        </td>

                        <td>
                            <a href="../uploads/owner/<?= $row['Photo']; ?>" target="_blank">
                                <img src="../uploads/owner/<?= $row['Photo']; ?>" 
                                     class="img-preview" 
                                     onerror="this.src='https://via.placeholder.com/80?text=No+Photo'">
                            </a>
                        </td>

                        <td>
                            <a href="../uploads/owner/<?= $row['IdProof']; ?>" target="_blank" class="doc-link">
                                📄 View ID Proof
                            </a>
                        </td>

                        <td>
                            <?php 
                                $status = $row['Status'];
                                $class = ($status == 'approved') ? 'bg-success' : (($status == 'rejected') ? 'bg-danger' : 'bg-warning text-dark');
                            ?>
                            <span class="badge badge-custom <?= $class; ?>">
                                <?= ucfirst($status); ?>
                            </span>
                        </td>

                        <td>
                            <?php if ($status == 'pending') { ?>
                                <div class="d-flex gap-2">
                                    <a href="approve_owner.php?id=<?= $row['OwnerId']; ?>"
                                       class="btn btn-success btn-action"
                                       onclick="return confirm('Approve this owner?');">
                                        Approve
                                    </a>

                                    <a href="reject_owner.php?id=<?= $row['OwnerId']; ?>"
                                       class="btn btn-danger btn-action"
                                       onclick="return confirm('Reject this owner?');">
                                        Reject
                                    </a>
                                </div>
                            <?php } else { ?>
                                <span class="text-muted small italic">Processed</span>
                            <?php } ?>
                        </td>
                    </tr>
                    <?php 
                        } 
                    } else {
                        echo "<tr><td colspan='7' class='empty-row'>No owners found in the database.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>