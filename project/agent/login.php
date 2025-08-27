<?php
session_start();
ob_start();
error_reporting(0);
include '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $query = "SELECT * FROM user WHERE username='$username' AND password='$password' AND role='agent'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['agent_id'] = $row['id'];
        $_SESSION['role'] = $row['role'];
        $_SESSION['username'] = $row['username'];

        header("Location: dashboard.php");  // ✅ redirect inside agent folder
        exit();
    } else {
        echo "<script>alert('Invalid username or password');</script>";
    }
}
?>