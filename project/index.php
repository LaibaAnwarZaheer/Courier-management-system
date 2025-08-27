<?php
session_start();
include 'db.php';


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // ----------- Admin Login -----------
    $sql_admin = "SELECT * FROM admin WHERE email='$email'";
    $result_admin = mysqli_query($conn, $sql_admin);

    if ($result_admin && mysqli_num_rows($result_admin) == 1) {
        $row = mysqli_fetch_assoc($result_admin);
        if (trim($password) === trim($row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['role'] = 'admin';
            $_SESSION['name'] = $row['name'];
            // $_SESSION['branch'] = $row['branch']; // Admin ka branch directly DB se
            header("Location: admin/dashboard.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        // ----------- Agent Login -----------
        $sql_agent = "SELECT * FROM agent WHERE email='$email'";
        $result_agent = mysqli_query($conn, $sql_agent);

        if ($result_agent && mysqli_num_rows($result_agent) == 1) {
            $row = mysqli_fetch_assoc($result_agent);
            if (trim($password) === trim($row['password'])) {
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['role'] = 'agent';
                $_SESSION['name'] = $row['name'];

                // ✅ Agar branch null hai to city ko use karo
                $_SESSION['branch'] = !empty($row['branch']) ? $row['branch'] : $row['city'];

                header("Location: agent/dashboard.php");
                exit();
            } else {
                $error = "Invalid password!";
            }
        } else {
            // ----------- Customer Login -----------
            $sql_customer = "SELECT * FROM customers WHERE email='$email'";
            $result_customer = mysqli_query($conn, $sql_customer);

            if ($result_customer && mysqli_num_rows($result_customer) == 1) {
                $row = mysqli_fetch_assoc($result_customer);
                if (trim($password) === trim($row['password'])) {
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['role'] = 'user';
                    $_SESSION['name'] = $row['name'];
                    header("Location: user/dashboard.php");
                    exit();
                } else {
                    $error = "Invalid password!";
                }
            } else {
                $error = "No user found with this email!";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* .login-container { width: 400px; margin: 100px auto; padding: 25px; border: 1px solid #ccc; border-radius: 10px; font-family: Arial, sans-serif; } */
        /* input, button { width: 100%; padding: 10px; margin: 8px 0; font-size: 16px; } */
        body { background:#697992ff; font-family: Arial, sans-serif; }
        .login-box {
            background: white;
            padding: 30px;
            max-width: 400px;
            margin: 80px auto;
            border-radius: 10px;
            box-shadow: 0 0 5px #ccc;
            margin-top: 115px;
        }
        .login-box h2 {
            text-align: center;
            margin-bottom: 25px;
        }
        .error { color: red; margin-bottom: 10px; text-align: center; }
        .text-center{
            margin-bottom: 15px;
            font-size: 14px;
            color: red;
            text-align: center;
        }
    </style>
</head>
<body>
    <?php
    //  include '../CMS-frontend/includes2/navbar.php'
     include 'include_files/navbar.php';

     ?>
<div class="login-box">
    <h2>Login</h2>
    <?php if(isset($error)) { echo "<p class='error'>$error</p>"; } ?>
    <form method="POST" action="">
        <input type="email" name="email" placeholder="Email Address" class="form-control mb-3" required autofocus>
        <input type="password" name="password" placeholder="Password" class="form-control mb-3" required>
        <button type="submit" class="btn btn-primary w-100">Login</button>
    </form>
    <p class="text-center mt-3">Not registered? <a href="user/register.php">Register here</a></p>

</div>

<?php
 include 'include_files/footer.php';
?>
</body>
</html>

