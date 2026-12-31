<?php
require "../includes/admin-check.php";
require "../includes/db.php";

if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['token'])) $_SESSION['token'] = bin2hex(random_bytes(32));

// Delete a student
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_student'])) {
    if (hash_equals($_SESSION['token'], $_POST['token'] ?? '')) {
        $id = (int) $_POST['delete_student'];
        $stmt = mysqli_prepare($conn, "DELETE FROM users WHERE id = ? AND role = 'student'");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
    }
    header("Location: manage-students.php");
    exit();
}

$result = mysqli_query($conn, "SELECT id, full_name, email, phone FROM users
                               WHERE role = 'student' ORDER BY id DESC");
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
            <tr><th>ID</th><th>Full Name</th><th>Email</th><th>Phone</th><th>Action</th></tr>

            <?php while ($student = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td><?= $student['id'] ?></td>
                    <td><?= htmlspecialchars($student['full_name']) ?></td>
                    <td><?= htmlspecialchars($student['email']) ?></td>
                    <td><?= htmlspecialchars($student['phone']) ?></td>
                    <td>
                        <form method="POST" onsubmit="return confirm('Delete this student and all their reports and claims?')">
                            <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">
                            <button type="submit" name="delete_student" value="<?= $student['id'] ?>">Delete</button>
                        </form>
                    </td>
                </tr>
            <?php } ?>

            <?php if (mysqli_num_rows($result) === 0) { ?>
                <tr><td colspan="5">No students found.</td></tr>
            <?php } ?>
        </table>
    </main>
</div>
</body>
</html>