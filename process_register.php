<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($username) || empty($email) || empty($password)) {
        header("Location: register.php?error=All fields required.");
        exit();
    }
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $username = mysqli_real_escape_string($conn, $username);
    $email = mysqli_real_escape_string($conn, $email);
    $hashed_password = mysqli_real_escape_string($conn, $hashed_password);
    
    $sql = "INSERT INTO users (username, email, password, role) VALUES ('$username', '$email', '$hashed_password', 'student')";
    
    if (mysqli_query($conn, $sql)) {
        $new_user_id = mysqli_insert_id($conn);
        header("Location: index.php?msg=Account created as student! Login now.");
    } else {
        $db_error = mysqli_error($conn);
        if (strpos($db_error, 'Duplicate') !== false) {
            header("Location: register.php?error=Username or email already used.");
        } else {
            header("Location: register.php?error=Registration failed: " . substr($db_error, 0, 100));
        }
    }
    exit();
}

mysqli_close($conn);
?>