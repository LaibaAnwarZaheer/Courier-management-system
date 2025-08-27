<?php
session_start();
include '../db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$admin_id = $_SESSION['user_id'];
$showPopup = false;
$popupMessage = "";

// Fetch admin details
$sql = "SELECT * FROM admin WHERE id = $admin_id";
$result = mysqli_query($conn, $sql);
if (!$result || mysqli_num_rows($result) == 0) {
    die("Admin not found.");
}
$admin = mysqli_fetch_assoc($result);

// Handle profile update
if (isset($_POST['update_profile'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $updateSql = "UPDATE admin SET name='$name', email='$email' WHERE id=$admin_id";
    if (mysqli_query($conn, $updateSql)) {
        $showPopup = true;
        $popupMessage = "Profile updated successfully!";
        $admin['name'] = $name;
        $admin['email'] = $email;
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
    } elseif ($old_password !== $admin['password']) { // plaintext check; change if hashed
        $showPopup = true;
        $popupMessage = "Old password is incorrect!";
    } else {
        $updatePass = "UPDATE admin SET password='$new_password' WHERE id=$admin_id";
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
    <title>Admin Profile</title>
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
      }
      *{box-sizing:border-box;}

      /* Wrapper */
      .wrap{
        display:flex; 
        gap:20px;
        align-items:flex-start;
        padding:20px;
      }

      /* Sidebar */
      .sidebar{
        width:260px;
        background:linear-gradient(180deg,#071129,#081426);
        padding:22px;
        border-radius:12px;
        height: 1100px;
            margin-left: -2px;
    margin-top: -4px;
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
        background:#3b82f6;
        color:white;
        border:none;
        border-radius:6px;
        margin-top:10px;
        cursor:pointer;
        font-weight:600;
      }
      button:hover{background:#2563eb;}
      h2{text-align:center;margin-bottom:20px;color:var(--accent);}
      hr{border-top:1px solid #9ca4b1ff;margin:20px 0;}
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

<div class="wrap">
  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="logo">Courier CMS — Admin</div>
    <div style="font-size:13px;color:var(--muted);margin-bottom:18px">Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?></div>
 <a class="nav-link" href="dashboard.php"><i class="fa-solid fa-gauge-high me-2"></i> Dashboard</a>
<a class="nav-link" href="add_courier.php"><i class="fa-solid fa-plus me-2"></i> Add Courier</a>
<a class="nav-link" href="view_courier.php"><i class="fa-solid fa-box me-2"></i> View Couriers</a>
<a class="nav-link" href="add_agent.php"><i class="fa-solid fa-user-plus me-2"></i> Add Agent</a>
<a class="nav-link" href="manage_agent.php"><i class="fa-solid fa-users me-2"></i> Manage Agents</a>
<a class="nav-link" href="manage_customer.php"><i class="fa-solid fa-address-book me-2"></i> Manage Customers</a>
<a class="nav-link" href="send_sms.php"><i class="fa-solid fa-paper-plane me-2"></i> Send SMS</a>
<a class="nav-link" href="view_sms_history.php"><i class="fa-solid fa-envelope-open-text me-2"></i> SMS History</a>
<a class="nav-link" href="report_form.php"><i class="fa-solid fa-file-arrow-down me-2"></i> Reports</a>

    <a class="nav-link" href="../logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
  </aside>


  <!-- Main Content -->
  <div class="main-content">
      <div class="form-box">
          <h2>Admin Profile</h2>
          <form method="POST">
              <input type="text" name="name" placeholder="Name" value="<?= htmlspecialchars($admin['name']); ?>" required>
              <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($admin['email']); ?>" required>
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
</div>

</body>
</html>
