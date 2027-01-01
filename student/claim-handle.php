<?php

require "../includes/session-check.php";
require "../includes/db.php";

$user_id = $_SESSION['user_id'];

// Check form submission
if ($_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: browse-items.php");
    exit();
}

// Get form data
$item_id = $_POST['item_id'] ?? '';
$message = trim($_POST['message'] ?? '');

if (!filter_var($item_id, FILTER_VALIDATE_INT) || $message == "") {
    $_SESSION['error'] = "Please provide a valid claim request.";
    header("Location: browse-items.php");
    exit();
}

$item_id = (int) $item_id;

// Check whether the item is available
$sql = "SELECT id FROM items
        WHERE id = ?
        AND type = 'found'
        AND status = 'active'
        AND user_id != ?";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $item_id, $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$item = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if (!$item) {
    $_SESSION['error'] = "This item is no longer available for claiming.";
    header("Location: browse-items.php");
    exit();
}

// Check for an existing pending claim
$sql = "SELECT id FROM claims
        WHERE item_id = ?
        AND claimant_id = ?
        AND status = 'pending'";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ii", $item_id, $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$existing_claim = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

if ($existing_claim) {
    $_SESSION['error'] = "You have already submitted a claim for this item.";
    header("Location: my-claims.php");
    exit();
}

// Insert claim request
$sql = "INSERT INTO claims (item_id, claimant_id, message, status)
        VALUES (?, ?, ?, 'pending')";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "iis", $item_id, $user_id, $message);

if (mysqli_stmt_execute($stmt)) {
    $_SESSION['success'] = "Your claim request has been submitted successfully.";
    header("Location: my-claims.php");
    exit();

} else {
    $_SESSION['error'] = "Unable to submit your claim. Please try again.";
    header("Location: claim-item.php?id=" . $item_id);
    exit();
}
?>