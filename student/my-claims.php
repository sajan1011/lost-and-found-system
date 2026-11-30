
<?php

$current_page = 'claims';

require "../includes/session-check.php";
require "../includes/db.php";

$user_id = $_SESSION['user_id'];

// Fetch student's claims
$sql = "SELECT claims.*, items.item_name, items.category, items.location, items.image
        FROM claims
        INNER JOIN items ON claims.item_id = items.id
        WHERE claims.claimant_id = ?
        ORDER BY claims.id DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Claims | KBC Lost & Found</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="layout">
        <?php include "sidebar.php"; ?>
        <main class="main">
            <div class="topbar">
                <h1 class="page-title">My Claims</h1>
            </div>
           
            <div class="claims-container">
                <?php
                if (mysqli_num_rows($result) > 0) {
                    while ($claim = mysqli_fetch_assoc($result)) {
                ?>
                        <div class="claim-card">
                            <div class="claim-image">
                                <?php
                                if (!empty($claim['image'])) {
                                ?>
                                    <img
                                        src="../<?= htmlspecialchars($claim['image']) ?>"
                                        alt="<?= htmlspecialchars($claim['item_name']) ?>"                                    >
                                <?php
                                } else {
                                ?>
                                    <div class="no-image">
                                        No Image
                                    </div>
                                <?php
                                }
                                ?>
                            </div>
                            <div class="claim-details">
                                <h3>
                                    <?= htmlspecialchars($claim['item_name']) ?>
                                </h3>
                                <p>
                                    <strong>Category:</strong>
                                    <?= htmlspecialchars($claim['category']) ?>
                                </p>
                                <p>
                                    <strong>Location:</strong>
                                    <?= htmlspecialchars($claim['location']) ?>
                                </p>
                                <p>
                                    <strong>Your Explanation:</strong>
                                    <?= htmlspecialchars($claim['message']) ?>
                                </p>
                                <p>
                                    <strong>Submitted:</strong>
                                    <?= htmlspecialchars($claim['created_at']) ?>
                                </p>
                                <div class="claim-status <?= htmlspecialchars($claim['status']) ?>">
                                    <?= ucfirst(htmlspecialchars($claim['status'])) ?>
                                </div>
                            </div>
                        </div>
                <?php
                    }
                } else {
                ?>
                    <div class="no-items">
                        <h3>No claims submitted yet</h3>
                        <p>
                            Your submitted claim requests will appear here.
                        </p>
                        <a href="browse-items.php">Browse Found Items</a>
                    </div>
                <?php
                }
                ?>
            </div>
        </main>
    </div>
</body>
</html>
<?php
mysqli_stmt_close($stmt);
mysqli_close($conn);

?>
