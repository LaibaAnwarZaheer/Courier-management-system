<?php
session_start();
include '../db.php';
 include '../include_files/sidebar.php';
// include '../test.php';


if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);

    // Check if email exists
    $check = mysqli_query($conn, "SELECT * FROM agent WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $message = "Email already exists!";
    } else {
        $insert = mysqli_query($conn, "INSERT INTO agent (name, email, password, city) VALUES ('$name', '$email', '$password', '$city')");
        if ($insert) {
            header("Location: manage_agent.php");
            exit();
        } else {
            $message = "Error adding agent!";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Add Agent</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<style>
 .container{
  width: 66%;
  color: #081426;
 }
 
    :root{
      --bg: #697992ff;
      --card: #233353ff;
      --muted: #9ca4b1ff;
      --accent: #3b82f6;
      --accent-2: #06b6d4;
      --radius: 12px;
      --text: #dde6f0ff;
    }
    *{
        box-sizing:border-box;
    }
    body{
    margin:0;
    font-family:Inter, Poppins, Arial;
    background:var(--bg);color:var(--text);
    min-height:100vh;
}
.wrap {
    display: flex;
    gap: 20px;
    padding: 20px;
}

/* Sidebar */
.sidebar {
    width: 260px;
    background: linear-gradient(180deg, #071129, #081426);
    padding: 22px;
    border-radius: 12px;
    margin-top: 0px;
    margin-left: 0px !important;
    height: 1336.19px; /* adjust if needed */
}
    .sidebar{
        width: 260px;
    background: linear-gradient(180deg, #071129, #081426);
    padding: 22px;
    border-radius: 12px;
    margin-top: 0px !important;
    margin-left: 0px !important;
    height: 1037px;
    }
    
.logo{
        font-weight:700;
        font-size:18px;
        color:var(--accent);
        margin-bottom:16px;
    }
    .nav-link{
        display:block;
        color:var(--muted);
        padding:10px;
        border-radius:8px;
        text-decoration:none;
        margin-bottom:6px;
    }
    .nav-link:hover{
        background:#0f2238;
        color:var(--text);
    }

/* Responsive */
@media (max-width: 900px) {
    .wrap {
        flex-direction: column;
    }
    .sidebar {
        width: 100%;
    }
}

  </style>

</head>
<body style="background-color: var(--bg);">

<div class="container mt-5">
<center> <h2  style="color: #071129;"><i class="fa fa-user-plus me-2" style="color: #071129;"></i> Add New Agent</h2></center> 

  <?php if ($message): ?>
    <div class="alert alert-warning"><?php echo $message; ?></div>
  <?php endif; ?>

  <br>
  <div class="container">
  <form method="POST" action="">
    <div class="mb-3">
      <label>Name</label>
      <input type="text" name="name" class="form-control" required />
    </div>
    <div class="mb-3">
      <label>Email</label>
      <input type="email" name="email" class="form-control" required />
    </div>
    <div class="mb-3">
      <label>Password</label>
      <input type="password" name="password" class="form-control" required />
    </div>
    <div class="mb-3">
      <label>City</label>
      <input type="text" name="city" class="form-control" required />
    </div>
    <button type="submit" class="btn btn-success">
      <i class="fa fa-plus me-1"></i> Add Agent
    </button>
    <a href="manage_agent.php" class="btn btn-secondary">
      <i class="fa fa-arrow-left me-1"></i> Back
    </a>
  </form>
</div>
</div>

</body>
</html>
