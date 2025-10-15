<?php
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin' || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: admin.php?error=Only admins can claim items.");
    exit();
}
$admin_id = $_SESSION['user_id'];
$found_id = (int)$_POST['found_id'];

$found_check_sql = "SELECT * FROM found_items WHERE id = $found_id AND status = 'open'";
$found_result = mysqli_query($conn, $found_check_sql);
if (mysqli_num_rows($found_result) == 0) {
    header("Location: admin.php?error=Found item not open or invalid.");
    exit();
}
$update_found_sql = "UPDATE found_items SET status = 'claimed' WHERE id = $found_id";
mysqli_query($conn, $update_found_sql);

$log_action = 'Found item claimed by admin';
$log_details = "Found ID: $found_id";
$log_sql = "INSERT INTO logs (user_id, action, details) VALUES ($admin_id, '$log_action', '$log_details')";
mysqli_query($conn, $log_sql);

header("Location: admin.php?msg=Found item claimed successfully! Status updated.");
exit();

mysqli_close($conn);
?>