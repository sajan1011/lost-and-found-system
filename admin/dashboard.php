
<?php
require "../includes/admin-check.php";
require "../includes/db.php";

// Total registered students
$sql = "SELECT COUNT(*) AS total FROM users WHERE role = 'student'";
$result = mysqli_query($conn, $sql);
$students = mysqli_fetch_assoc($result)['total'];

// Total lost items
$sql = "SELECT COUNT(*) AS total FROM items WHERE type = 'lost'";
$result = mysqli_query($conn, $sql);
$lost_items = mysqli_fetch_assoc($result)['total'];

// Total found items
$sql = "SELECT COUNT(*) AS total FROM items WHERE type = 'found'";
$result = mysqli_query($conn, $sql);
$found_items = mysqli_fetch_assoc($result)['total'];

// Total pending claims
$sql = "SELECT COUNT(*) AS total FROM claims WHERE status = 'pending'";
$result = mysqli_query($conn, $sql);
$pending_claims = mysqli_fetch_assoc($result)['total'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

    <div class="layout">

        <?php include "sidebar.php"; ?>

        <main class="main">

            <h1>Admin Dashboard</h1>
            <h2>Dashboard Overview</h2>

            <div class="dashboard-cards">

                <div class="dashboard-card">
                    <svg class="card-icon" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path
                        d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                    <h3>Total Students</h3>
                    <p><?= $students ?></p>
                </div>

                <div class="dashboard-card">
                    <svg class="card-icon" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path
                        d="M20 20l-4-4"/></svg>
                    <h3>Total Lost Items</h3>
                    <p><?= $lost_items ?></p>
                </div>

                <div class="dashboard-card">
                    <svg class="card-icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path
                        d="M8 12l3 3 5-6"/></svg>
                    <h3>Total Found Items</h3>
                    <p><?= $found_items ?></p>
                </div>

                <div class="dashboard-card">
                    <svg class="card-icon" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path
                        d="M12 7v5l3 2"/></svg>
                    <h3>Pending Claims</h3>
                    <p><?= $pending_claims ?></p>
                </div>

            </div>

        </main>

    </div>

</body>
</html>
