<?php
require "../includes/admin-check.php";
require "../includes/db.php";

$sql = "SELECT id, full_name, email
        FROM users
        WHERE role = 'student'
        ORDER BY id DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Students</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="layout">

    <?php include "sidebar.php"; ?>

    <main class="main">
        <h1>Manage Students</h1>

        <p>Total Students: <?= mysqli_num_rows($result) ?></p>

        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
            </tr>

            <?php if (mysqli_num_rows($result) > 0) { ?>
                <?php while ($student = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $student['id'] ?></td>
                        <td><?= htmlspecialchars($student['full_name']) ?></td>
                        <td><?= htmlspecialchars($student['email']) ?></td>
                    </tr>
                <?php } ?>
            <?php } else { ?>
                <tr>
                    <td colspan="3">No students found.</td>
                </tr>
            <?php } ?>
        </table>
    </main>

</div>

</body>
</html>