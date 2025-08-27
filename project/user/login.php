<?php
session_start();
include '../db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = trim($_POST['password']); 

    $sql = "SELECT * FROM customers WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $user = mysqli_fetch_assoc($result);

        $stored_password = trim($user['password']);  

        if ($password === $stored_password) {
            // Login success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = 'user';

            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Invalid password!";
        }
    } else {
        $message = "No user found with this email!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f4f4f4; font-family: Arial, sans-serif; }
        .login-box {
            background: white;
            padding: 30px;
            max-width: 400px;
            margin: 80px auto;
            border-radius: 10px;
            box-shadow: 0 0 12px #ccc;
        }
        .login-box h2 {
            text-align: center;
            margin-bottom: 25px;
        }
        .message {
            margin-bottom: 15px;
            font-size: 14px;
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
<?php
include '../include_files/navbar.php';
?>
<div class="login-box">
    <h2>User Login</h2>

    <?php if($message): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="email" name="email" placeholder="Email Address" class="form-control mb-3" required>
        <input type="password" name="password" placeholder="Password" class="form-control mb-3" required>
        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>

    <p class="text-center mt-3">Not registered? <a href="register.php">Register here</a></p>
</div>
<?php
include '../include_files/footer.php';
?>
</body>
</html>
