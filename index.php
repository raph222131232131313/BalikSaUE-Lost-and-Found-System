<?php include 'config.php' ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - BalikSaUE</title>
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="login-container">
        <div class="logo">
            <h1>BalikSaUE</h1>
        </div>

        <?php
        if (isset($_GET['msg'])) {
            echo "<p class='success'>" . htmlspecialchars($_GET['msg']) . "</p>";
        }
        if (isset($_GET['error'])) {
            echo "<p class='error'>" . htmlspecialchars($_GET['error']) . "</p>";
        }
        ?>

        <form class="login-form" action="process_login.php" method="POST">
            <div class="form-group">
                <input type="text" name="username" placeholder="Username" required>
            </div>
            
            <div class="form-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            
            <button type="submit" class="login-btn">
                Sign In
            </button>
            
            <div class="form-footer">
                <a href="register.php">Create Account</a>
            </div>
        </form>
    </div>
</body>
</html>