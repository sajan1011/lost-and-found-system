
<?php

require "../includes/admin-check.php";
require "../includes/db.php";

// Process claim action
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $claim_id = (int) ($_POST['claim_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($claim_id > 0 && ($action == 'approve' || $action == 'reject')) {

        mysqli_begin_transaction($conn);

        try {
            $sql = "SELECT claims.item_id, claims.status, items.status AS item_status
                    FROM claims
                    INNER JOIN items ON claims.item_id = items.id
                    WHERE claims.id = ?
                    FOR UPDATE";

            $stmt = mysqli_prepare($conn, $sql);
            mysqli_stmt_bind_param($stmt, "i", $claim_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $claim = mysqli_fetch_assoc($result);
            mysqli_stmt_close($stmt);

            if (!$claim || $claim['status'] != 'pending') {
                throw new Exception("This claim is no longer pending.");
            }

            if ($action == 'approve') {

                if ($claim['item_status'] != 'active') {
                    throw new Exception("This item is no longer available.");
                }

                // Approve this claim
                $sql = "UPDATE claims SET status = 'approved' WHERE id = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "i", $claim_id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                // Mark the item as claimed
                $sql = "UPDATE items SET status = 'claimed' WHERE id = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "i", $claim['item_id']);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

                // Reject the other pending claims for this item
                $sql = "UPDATE claims SET status = 'rejected'
            WHERE item_id = ? AND id != ? AND status = 'pending'";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "ii", $claim['item_id'], $claim_id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);

            } else {

                $sql = "UPDATE claims SET status = 'rejected' WHERE id = ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "i", $claim_id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }

            mysqli_commit($conn);

            $_SESSION['success'] = "Claim updated successfully.";

        } catch (Exception $e) {
            mysqli_rollback($conn);
            $_SESSION['error'] = $e->getMessage();
        }
    }

    header("Location: manage-claims.php");
    exit();
}

// Get all claims
$sql = "SELECT claims.*, items.item_name, items.image,
               items.category, items.location,
               users.full_name AS claimant_name, users.email
        FROM claims
        INNER JOIN items ON claims.item_id = items.id
        INNER JOIN users ON claims.claimant_id = users.id
        ORDER BY claims.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Claims</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

    <div class="layout">

        <?php include "sidebar.php"; ?>

        <main class="main">
            <h1>Manage Claims</h1>

            <?php if (isset($_SESSION['success'])) { ?>
                <p><?= htmlspecialchars($_SESSION['success']) ?></p>
                <?php unset($_SESSION['success']); ?>
            <?php } ?>

            <?php if (isset($_SESSION['error'])) { ?>
                <p><?= htmlspecialchars($_SESSION['error']) ?></p>
                <?php unset($_SESSION['error']); ?>
            <?php } ?>

            <table border="1" cellpadding="10">
                <tr>
                    <th>Claim ID</th>
                    <th>Item</th>
                    <th>Claimant</th>
                    <th>Email</th>
                    <th>Message</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>

                <?php if (mysqli_num_rows($result) > 0) { ?>
                    <?php while ($claim = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= $claim['id'] ?></td>
                            <td><?= htmlspecialchars($claim['item_name']) ?></td>
                            <td><?= htmlspecialchars($claim['claimant_name']) ?></td>
                            <td><?= htmlspecialchars($claim['email']) ?></td>
                            <td><?= nl2br(htmlspecialchars($claim['message'])) ?></td>
                            <td><?= htmlspecialchars($claim['created_at']) ?></td>
                            <td><?= htmlspecialchars($claim['status']) ?></td>

                            <td>
                        <?php if ($claim['status'] == 'pending') { ?>

                            <form method="POST">
                                <input type="hidden" name="claim_id" value="<?= $claim['id'] ?>">

                                <button type="submit" name="action" value="approve">
                                    Approve
                                </button>

                                <button type="submit" name="action" value="reject">
                                    Reject
                                </button>
                            </form>

                        <?php } else { ?>
                            No action
                        <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="8">No claims found.</td>
                    </tr>
                <?php } ?>
            </table>
        </main>

    </div>

</body>
</html>
