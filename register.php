<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BalikSaUE - Sign Up</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
    <div class="container">
        <div class="logo">
            <h1>BalikSaUE</h1>
        </div>
        
        <?php 
        if (isset($_GET['error'])) {
            echo "<p class='error'>" . htmlspecialchars($_GET['error']) . "</p>";
        }
        if (isset($_GET['msg'])) {
            echo "<p class='success'>" . htmlspecialchars($_GET['msg']) . "</p>";
        }
        ?>
        
        <form action="process_register.php" method="POST" id="signupForm">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required placeholder="Enter your username">
            </div>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" required placeholder="Enter your email">
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required placeholder="Create a password">
            </div>
            
            <button type="submit" class="btn-signup">
                <span class="btn-text">Create Account</span>
            </button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="index.php">Sign in here</a>
        </div>
    </div>
</body>
</html>