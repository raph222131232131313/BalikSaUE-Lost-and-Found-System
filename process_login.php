<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    if (empty($username) || empty($password)) {
        header("Location: index.php?error=Username and password required.");
        exit();
    }
    $username = mysqli_real_escape_string($conn, $username);
    $sql = "SELECT * FROM users WHERE username='$username'";
    $result = mysqli_query($conn, $sql);
    
    if ($result) {
        $user = mysqli_fetch_assoc($result);
        
        if ($user) {
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['username'] = $user['username'];
                
                if ($_SESSION['role'] == 'admin') {
                    header("Location: admin.php");
                } else {
                    header("Location: student.php");
                }
                exit();
            } else {
                header("Location: index.php?error=Wrong password.");
                exit();
            }
        } else {
            header("Location: index.php?error=Username not found.");
            exit();
        }
    } else {
        header("Location: index.php?error=Login failed - try again.");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}

mysqli_close($conn);
?>