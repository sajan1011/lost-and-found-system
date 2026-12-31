
<?php

require_once "session-check.php";

if ($_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

?>
