<?php
session_start();
include '../db.php';

$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

if ($password !== $confirm_password) {
    $message = "Passwords do not match!";
} else {
    $hashed_password = $password;  // yahan define karo variable

    $check = "SELECT * FROM customers WHERE email='$email'";
    $check_result = mysqli_query($conn, $check);

    if (mysqli_num_rows($check_result) > 0) {
        $message = "Email already registered!";
    } else {
        $sql = "INSERT INTO customers (name, email, phone, address, city, password) VALUES ('$name', '$email', '$phone', '$address', '$city', '$hashed_password')";
        if (mysqli_query($conn, $sql)) {
            $message = "Registration successful! You can now <a href='login.php'>login</a>.";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Registration</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#f4f4f4; font-family: Arial, sans-serif; }
        .register-box {
            background: white;
            padding: 30px;
            max-width: 450px;
            margin: 60px auto;
            border-radius: 10px;
            box-shadow: 0 0 12px #ccc;
        }
        .register-box h2 {
            text-align: center;
            margin-bottom: 25px;
        }
        input, textarea {
            margin-bottom: 15px;
        }
        .message {
            margin-bottom: 15px;
            font-size: 14px;
            color: green;
        }
        .message a {
            color: #007bff;
            text-decoration: none;
        }
    </style>
</head>
<body>
<?php
include '../include_files/navbar.php';
?>
<div class="register-box">
    <h2>User Registration</h2>

    <?php if($message): ?>
        <div class="message"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <input type="text" name="name" placeholder="Full Name" class="form-control" required style="margin-bottom: 15px;">
        <input type="email" name="email" placeholder="Email Address" class="form-control" required style="margin-bottom: 15px;">
        <input type="text" name="phone" placeholder="Phone Number" class="form-control" required style="margin-bottom: 15px;">
        <textarea name="address" placeholder="Address" class="form-control" required style="margin-bottom: 15px;"></textarea>
        <input type="text" name="city" placeholder="City" class="form-control" required style="margin-bottom: 15px;">
        <input type="password" name="password" placeholder="Password" class="form-control" required style="margin-bottom: 15px;">
        <input type="password" name="confirm_password" placeholder="Confirm Password" class="form-control" required style="margin-bottom: 15px;">
        <button type="submit" class="btn btn-primary w-100">Register</button>
    </form>

    <p class="text-center mt-3">Already registered? <a href="login.php">Login here</a></p>
</div>
<?php include '../include_files/footer.php'?>
</body>
</html>
