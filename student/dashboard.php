<?php

$current_page = 'dashboard';
require "../includes/session-check.php";
require "../includes/db.php";

$user_id = $_SESSION['user_id'];
$full_name = $_SESSION['full_name'];

$total_reports = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM items WHERE user_id = $user_id"))['total'];
$lost_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM items WHERE user_id = $user_id AND type = 'lost'"))['total'];
$found_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM items WHERE user_id = $user_id AND type = 'found'"))['total'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | KBC Lost & Found</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>
    <div class="layout">
        <?php include "sidebar.php"; ?>
        <div class="main">
            <div class="topbar">
                <h1 class="page-title" style="border:none; margin:0; padding:0;">Dashboard</h1>
                <div class="welcome">Welcome, <strong><?= htmlspecialchars($full_name) ?></strong></div>
            </div>
            <div class="summary-grid">
                <div class="summary-card">
                    <h2><?= $total_reports ?></h2>
                    <p>Total Reports</p>
                </div>
                <div class="summary-card">
                    <h2><?= $lost_count ?></h2>
                    <p>Lost Items Reported</p>
                </div>
                <div class="summary-card">
                    <h2><?= $found_count ?></h2>
                    <p>Found Items Reported</p>
                </div>
            </div>
            <?php

            $stmt = mysqli_prepare($conn, "SELECT items.item_name, claims.status, claims.created_at
        FROM claims JOIN items ON items.id = claims.item_id
        WHERE claims.claimant_id = ?
        ORDER BY claims.id DESC LIMIT 5");
            mysqli_stmt_bind_param($stmt, "i", $_SESSION['user_id']);
            mysqli_stmt_execute($stmt);
            $claims = mysqli_stmt_get_result($stmt);
            ?>
            <h2 class="recent-title">My Recent Claims</h2>
            <table class="recent-table" border="1px solid black">
                <tr><th>Item</th><th>Date</th><th>Status</th></tr>
                <?php while ($claim = mysqli_fetch_assoc($claims)) { ?>
                    <tr>
                        <td><?= htmlspecialchars($claim['item_name']) ?></td>
                        <td><?= date('d M Y', strtotime($claim['created_at'])) ?></td>
                        <td><span class="claim-status <?= $claim['status'] ?>"><?= $claim['status'] ?></span></td>
                    </tr>
                <?php } ?>
                <?php if (mysqli_num_rows($claims) === 0) { ?>
                    <tr><td colspan="3">No claims yet.</td></tr>
                <?php } ?>
            </table>
        </div>
    </div>
</body>

</html>