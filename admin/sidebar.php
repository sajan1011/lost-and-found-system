<?php
$page = basename($_SERVER['PHP_SELF']);
?>
 
<div class="sidebar">
    <h2>KBC Lost &amp; Found
        <span>Admin Panel</span>
    </h2>


    <ul>
        <li><a href="dashboard.php" class="<?= $page === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a></li>
        <li><a href="manage-items.php" class="<?= $page === 'manage-items.php' ? 'active' : '' ?>">Manage Items</a></li>
        <li><a href="manage-claims.php" class="<?= $page === 'manage-claims.php' ? 'active' : '' ?>">Manage
            Claims</a></li>
        <li><a href="manage-students.php" class="<?= $page === 'manage-students.php' ? 'active' : '' ?>">Manage
            Students</a></li>
        <li><a href="../logout.php" class="logout-btn">Logout</a></li>
    </ul>
</div>