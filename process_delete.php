<?php
include 'config.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin' || $_SERVER['REQUEST_METHOD'] != 'POST'){
    header ("Location: admin.php");
    exit();
}
$admin_id = $_SESSION['user_id'];
$found_id = (int)$_POST['found_id'];
$delete_sql = "DELETE FROM found_items WHERE id = $found_id";
if(mysqli_query($conn,$delete_sql)){
    header("Location: admin.php ? msg= Item deleted!");
}
else{
    header("Location: admin.php ? error = Delete failed.");
}
exit();
?>