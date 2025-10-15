<?php
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SERVER['REQUEST_METHOD'] != 'POST') {
    header("Location: student.php?error=Not logged in or invalid form.");
    exit();
}

$user_id = $_SESSION['user_id'];
$item_type = $_POST['item_type'] ?? '';
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$location = trim($_POST['location'] ?? '');

if (empty($title) || empty($item_type)) {
    header("Location: student.php?error=Missing title or type. Try again.");
    exit();
}
if ($_SESSION['role'] == 'student' && $item_type != 'lost') {
    header("Location: student.php?error=Students can only post lost items.");
    exit();
}
if ($item_type == 'lost') {
    $date_lost = $_POST['date_lost'] ?? '';
    if (empty($date_lost)) {
        header("Location: student.php?error=Missing date lost. Try again.");
        exit();
    }
    $date = mysqli_real_escape_string($conn, $date_lost);
    $table_name = 'lost_items';
    $date_field = 'date_lost';
} else {
    $date_found = $_POST['date_found'] ?? '';
    if (empty($date_found)) {
        header("Location: admin.php?error=Missing date found. Try again.");
        exit();
    }
    $date = mysqli_real_escape_string($conn, $date_found);
    $table_name = 'found_items';
    $date_field = 'date_found';
}
$title_escaped = mysqli_real_escape_string($conn, $title);
$description_escaped = mysqli_real_escape_string($conn, $description);
$location_escaped = mysqli_real_escape_string($conn, $location);

$sql = "INSERT INTO $table_name (user_id, title, description, location, $date_field) VALUES ($user_id, '$title_escaped', '$description_escaped', '$location_escaped', '$date')";

if (mysqli_query($conn, $sql)) {
    if ($_SESSION['role'] == 'student') {
        header("Location: student.php?msg=Lost item posted successfully!");
    } else {
        header("Location: admin.php?msg=Found item added successfully!");
    }
} else {
    $db_error = mysqli_error($conn);
    if ($_SESSION['role'] == 'student') {
        header("Location: student.php?error=Post failed: " . substr($db_error, 0, 100));
    } else {
        header("Location: admin.php?error=Add failed: " . substr($db_error, 0, 100));
    }
}
exit();

mysqli_close($conn);
?>