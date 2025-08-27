<?php
session_start();
include('../db.php');

if (isset($_POST['login'])) {
    $email = $_POST['username']; // input field name is still 'username'
    $password = $_POST['password'];

    $query = "SELECT * FROM user WHERE username='$email' AND password='$password' AND role='admin'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {
        $_SESSION['admin_email'] = $email;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Invalid login!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login - Courier System</title>
    <link rel="stylesheet" href="../css/admin.css"> <!-- optional styling -->
</head>
<body>
    <h2>Admin Login</h2>
    <form method="post">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit" name="login">Login</button>
    </form>

    <?php if (isset($error)) {
        echo "<p style='color:red;'>$error</p>";
    } ?>
</body>
</html>
