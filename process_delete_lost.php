<?php
include 'config.php';

// Check if user is admin and request is POST
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin' || $_SERVER['REQUEST_METHOD'] != 'POST'){
    header("Location: admin.php");
    exit();
}

$admin_id = $_SESSION['user_id'];
$lost_id = (int)$_POST['lost_id'];

// Delete the lost item using prepared statement (more secure)
$stmt = mysqli_prepare($conn, "DELETE FROM lost_items WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $lost_id);

if(mysqli_stmt_execute($stmt)){
    // Log the deletion
    $log_sql = "INSERT INTO logs (user_id, action, details) VALUES ($admin_id, 'delete_lost_item', 'Deleted lost item ID: $lost_id')";
    mysqli_query($conn, $log_sql);
    
    header("Location: items.php?msg=Lost item deleted successfully!");
} else {
    header("Location: items.php?error=Delete failed.");
}

mysqli_stmt_close($stmt);
mysqli_close($conn);
exit();
?>