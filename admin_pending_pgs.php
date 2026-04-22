<?php
$con = mysqli_connect("localhost", "root", "", "pro1");

// Handle Approval Logic
if (isset($_GET['approve'])) {
    // Using mysqli_real_escape_string for basic security
    $id = mysqli_real_escape_string($con, $_GET['approve']);
    mysqli_query($con, "UPDATE pgdetail SET IsVerified=1 WHERE PGId='$id'");
    header("Location: admin_pending_pgs.php");
    exit();
}

// Fetch Pending PGs - Matching your column names exactly
$pgs = mysqli_query($con, "
    SELECT p.*, o.Name as OwnerName
    FROM pgdetail p
    JOIN owner o ON p.OwnerId = o.OwnerId
    WHERE p.IsVerified = 0
");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin | Pending Approvals</title>
    <style>
        :root {
            --primary: #6366f1;
            --success: #10b981;
            --bg: #f3f4f6;
            --text-main: #1f2937;
            --text-sub: #6b7280;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: var(--bg);
            color: var(--text-main);
            margin: 0;
            padding: 40px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        h3 {
            font-size: 1.5rem;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        h3::before {
            content: '';
            width: 4px;
            height: 24px;
            background: var(--primary);
            border-radius: 4px;
        }

        .table-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #f9fafb;
            padding: 16px;
            text-align: left;
            font-size: 0.75rem;
            text-transform: uppercase;
            color: var(--text-sub);
            border-bottom: 1px solid #e5e7eb;
        }

        td {
            padding: 16px;
            vertical-align: middle;
            border-bottom: 1px solid #f3f4f6;
        }

        .pg-img {
            width: 90px;
            height: 65px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #e5e7eb;
        }

        .pg-name {
            font-weight: 600;
            color: var(--primary);
            display: block;
        }

        .pg-loc {
            font-size: 0.85rem;
            color: var(--text-sub);
        }

        .badge {
            padding: 4px 12px;
            border-radius: 50px;
            font-size: 0.7rem;
            font-weight: 700;
            background: #fef3c7;
            color: #92400e;
            text-transform: uppercase;
        }

        .btn-approve {
            background-color: var(--success);
            color: white;
            padding: 8px 20px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            transition: 0.2s;
            display: inline-block;
        }

        .btn-approve:hover {
            background-color: #059669;
            transform: translateY(-1px);
        }

        .empty-state {
            padding: 50px;
            text-align: center;
            color: var(--text-sub);
        }
    </style>
</head>
<body>

<div class="container">
    <h3>Pending PG Approvals</h3>

    <div class="table-card">
        <table>
            <thead>
                <tr>
                    <th>Preview</th>
                    <th>PG Details</th>
                    <th>Owner</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if(mysqli_num_rows($pgs) > 0) {
                    while($row = mysqli_fetch_assoc($pgs)) { 
                ?>
                <tr>
                    <td>
                        <img src="../uploads/pg/<?= $row['Image'] ?>" 
     alt="PG Preview" 
     class="pg-img" 
     onerror="this.src='https://via.placeholder.com/90x65?text=No+Image'">
                    </td>
                    <td>
                        <span class="pg-name"><?= htmlspecialchars($row['PGName']) ?></span>
                        <span class="pg-loc">📍 <?= htmlspecialchars($row['City']) ?>, <?= htmlspecialchars($row['State']) ?></span>
                    </td>
                    <td>
                        <div style="font-size: 0.9rem; font-weight: 500;"><?= htmlspecialchars($row['OwnerName']) ?></div>
                    </td>
                    <td>
                        <span class="badge">Pending Review</span>
                    </td>
                    <td>
                        <a href="?approve=<?= $row['PGId'] ?>" class="btn-approve" onclick="return confirm('Verify this PG?')">
                            Approve
                        </a>
                    </td>
                </tr>
                <?php 
                    } 
                } else {
                    echo "<tr><td colspan='5' class='empty-state'>No pending PGs found.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>