
<?php
require "../includes/admin-check.php";
require "../includes/db.php";

// Delete item
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_item'])) {
    $item_id = (int) $_POST['item_id'];

    $sql = "SELECT image FROM items WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $item_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $item = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($item) {
        $sql = "DELETE FROM items WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $item_id);

        if (mysqli_stmt_execute($stmt)) {
            if (!empty($item['image']) && strpos($item['image'], 'uploads/') === 0) {
                $image_path = "../" . $item['image'];

                if (file_exists($image_path)) {
                    unlink($image_path);
                }
            }
            $_SESSION['success'] = "Item deleted successfully.";
        } else {
            $_SESSION['error'] = "Unable to delete item.";
        }

        mysqli_stmt_close($stmt);
    }

    header("Location: manage-items.php");
    exit();
}

// Get all items
$sql = "SELECT items.*, users.full_name
        FROM items
        INNER JOIN users ON items.user_id = users.id
        ORDER BY items.id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Items</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="layout">

    <?php include "sidebar.php"; ?>

    <main class="main">
        <h1>Manage Items</h1>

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
                <th>ID</th>
                <th>Image</th>
                <th>Item Name</th>
                <th>Type</th>
                <th>Category</th>
                <th>Location</th>
                <th>Reported By</th>
                <th>Status</th>
                <th>Action</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>
                <?php while ($item = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $item['id'] ?></td>

                        <td>
                            <?php if (!empty($item['image'])) { ?>
                                <img src="../<?= htmlspecialchars($item['image']) ?>"
                                     width="70" alt="Item image">
                            <?php } else { ?>
                                No image
                            <?php } ?>
                        </td>

                        <td><?= htmlspecialchars($item['item_name']) ?></td>
                        <td><?= htmlspecialchars($item['type']) ?></td>
                        <td><?= htmlspecialchars($item['category']) ?></td>
                        <td><?= htmlspecialchars($item['location']) ?></td>
                        <td><?= htmlspecialchars($item['full_name']) ?></td>
                        <td><?= htmlspecialchars($item['status']) ?></td>

                        <td>
                            <form method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this item?');">

                                <input type="hidden" name="item_id"
                                       value="<?= $item['id'] ?>">

                                <button type="submit" name="delete_item">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="9">No items found.</td>
                </tr>
            <?php } ?>
        </table>
    </main>
</div>
</body>
</html>
