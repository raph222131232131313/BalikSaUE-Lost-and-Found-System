<?php 
include 'config.php';

session_destroy();
mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout - BalikSaUE</title>
    <link rel="stylesheet" href="logout.css">
</head>
<body>
    <div class="logout-container">
        <div class="logout-icon">👋</div>
        <h2>Logout Successful</h2>
        <p class="success">You have been logged out successfully!</p>
        <a href="index.php" class="btn">Go back to Login</a>
    </div>
</body>
</html>