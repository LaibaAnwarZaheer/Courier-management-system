<?php
session_start();
include '../db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'agent') {
    header("Location: ../login.php");
    exit();
}

$agent_id = $_SESSION['user_id'];
$showPopup = false;
$popupMessage = "";

// Fetch agent details
$sql = "SELECT * FROM agent WHERE id = $agent_id";
$result = mysqli_query($conn, $sql);
if (!$result || mysqli_num_rows($result) == 0) {
    die("Agent not found.");
}
$agent = mysqli_fetch_assoc($result);

// Handle profile update
if (isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);

    $updateSql = "UPDATE agent SET name='$name', email='$email', city='$city' WHERE id=$agent_id";
    if (mysqli_query($conn, $updateSql)) {
        $showPopup = true;
        $popupMessage = "Profile updated successfully!";
        $agent['name'] = $name;
        $agent['email'] = $email;
        $agent['city'] = $city;
    } else {
        $showPopup = true;
        $popupMessage = "Failed to update profile: " . mysqli_error($conn);
    }
}

// Handle password change
if (isset($_POST['change_password'])) {
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        $showPopup = true;
        $popupMessage = "New password and confirm password do not match!";
    } elseif ($old_password !== $agent['password']) { // plaintext check
        $showPopup = true;
        $popupMessage = "Old password is incorrect!";
    } else {
        $updatePass = "UPDATE agent SET password='$new_password' WHERE id=$agent_id";
        if (mysqli_query($conn, $updatePass)) {
            $showPopup = true;
            $popupMessage = "Password changed successfully!";
        } else {
            $showPopup = true;
            $popupMessage = "Failed to change password: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Agent Profile</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root{
          --bg: #697992ff;
          --card: #233353ff;
          --muted: #9ca4b1ff;
          --accent: #3b82f6;
          --text: #dde6f0ff;
        }
        body{
          margin:0;
          font-family: 'Poppins', Arial, sans-serif;
          background:var(--bg);
          color:var(--text);
          min-height:100vh;
          display:flex;
        }
        *{box-sizing:border-box;}

        /* Sidebar */
        .sidebar{
          width:260px;
          background:linear-gradient(180deg,#071129,#081426);
          padding:22px;
          border-radius:12px;
            height: 1100px;
    margin-left: 20px;
    margin-top: 20px;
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

        /* Main content */
        .main-content{
          flex:1;
          display:flex;
          justify-content:center;
          align-items:flex-start;
          padding:40px;
        }
        .form-box{
          background:var(--card);
          padding:30px;
          border-radius:12px;
          width:400px;
          box-shadow:0 4px 20px rgba(0,0,0,0.2);
        }
        .form-box h2{
          text-align:center;
          margin-bottom:20px;
          color:var(--accent);
        }
        input{
          width:100%;
          padding:10px;
          margin:10px 0;
          border-radius:6px;
          border:1px solid #ccc;
        }
        button{
          width:100%;
          padding:12px;
          background:var(--accent);
          color:white;
          border:none;
          border-radius:6px;
          margin-top:10px;
          cursor:pointer;
          font-weight:600;
        }
        button:hover{
          background:#2563eb;
        }
        hr{
          border-top:1px solid #9ca4b1ff;
          margin:20px 0;
        }
    </style>
</head>
<body>

<?php if($showPopup): ?>
<script>
Swal.fire({
    icon: 'info',
    title: 'Notice',
    text: "<?= addslashes($popupMessage) ?>",
    timer: 2500,
    showConfirmButton: false
});
</script>
<?php endif; ?>

<!-- Sidebar -->
 <aside class="sidebar">
    <div class="logo">Courier CMS — Agent</div>
    <div style="font-size:13px;color:var(--muted);margin-bottom:18px">
        Welcome, <?= htmlspecialchars($_SESSION['name'] ?? 'Agent') ?>
    </div>
    <a class="nav-link" href="dashboard.php"><i class="fa-solid fa-gauge-high me-2"></i> Dashboard</a>
    <a class="nav-link" href="add_courier.php"><i class="fa-solid fa-plus me-2"></i> Add Courier</a>
    <a class="nav-link" href="view_courier.php"><i class="fa-solid fa-box me-2"></i> View Couriers</a>
    <a class="nav-link" href="report_form.php"><i class="fa-solid fa-file-arrow-down me-2"></i> Reports</a>
    <a class="nav-link" href="profile.php"><i class="fa-solid fa-user me-2"></i> Profile</a>
    <a class="nav-link" href="../logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
  </aside>

<!-- Main Content -->
<div class="main-content">
    <div class="form-box">
        <h2>Agent Profile</h2>
        <form method="POST">
            <input type="text" name="name" placeholder="Name" value="<?= htmlspecialchars($agent['name']); ?>" required>
            <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($agent['email']); ?>" required>
            <input type="text" name="city" placeholder="City" value="<?= htmlspecialchars($agent['city']); ?>" required>
            <button type="submit" name="update_profile">Update Profile</button>
        </form>

        <hr>

        <form method="POST">
            <input type="password" name="old_password" placeholder="Old Password" required>
            <input type="password" name="new_password" placeholder="New Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm New Password" required>
            <button type="submit" name="change_password">Change Password</button>
        </form>
    </div>
</div>

</body>
</html>
