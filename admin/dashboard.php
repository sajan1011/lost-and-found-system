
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
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <h1>Admin Dashboard</h1>

    <h2>Dashboard Overview</h2>

    <div>
        <h3>Total Students</h3>
        <p><?= $students ?></p>
    </div>

    <div>
        <h3>Total Lost Items</h3>
        <p><?= $lost_items ?></p>
    </div>

    <div>
        <h3>Total Found Items</h3>
        <p><?= $found_items ?></p>
    </div>

    <div>
        <h3>Pending Claims</h3>
        <p><?= $pending_claims ?></p>
    </div>

</body>
</html>
