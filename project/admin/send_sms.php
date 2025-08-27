<?php
session_start();
include '../db.php';
include 'sms_function.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if (!empty($phone_number) && !empty($message)) {
        if (sendSMS($phone_number, $message)) {
            $success = "✅ SMS sent successfully!";
        } else {
            $error = "❌ Failed to send SMS.";
        }
    } else {
        $error = "⚠ Please fill all fields.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Send SMS</title>
    <link rel="stylesheet" href="../css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
       :root{
          --bg: #697992ff;
          --card: #233353ff;
          --muted: #9ca4b1ff;
          --accent: #3b82f6;
          --accent-2: #06b6d4;
          --radius: 12px;
          --text: #dde6f0ff;
        }
        body{
          margin:0;
          font-family:Inter, Poppins, Arial;
          background:var(--bg);
          color:var(--text);
          min-height:100vh;
        }
        *{box-sizing:border-box;}
        
        /* Layout */
        .wrap{
          display: flex;
          gap:20px;
          padding:20px;
        }

        /* Sidebar */
        .sidebar{
          width:260px;
          background:linear-gradient(180deg,#071129,#081426);
          padding:22px;
          border-radius:12px;
          flex-shrink:0;
          height:1100px;
             margin-left: -19px;
    margin-top: -20px;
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
            font-size:16px;
        }
        .nav-link i{
            margin-right:8px;
        }
        .nav-link:hover{
            background:#0f2238;
            color:var(--text);
        }

        /* Main content */
        .main-content{
          flex:1;
          padding:20px;
        }

        /* Form */
        .form-container {
            max-width: 500px;
            margin:auto;
            background: #f9f9f9;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px #ccc;
            color:#000;
        }
        input, textarea, button {
            width: 100%; 
            padding: 10px;
            margin-top: 10px;
        }
        button { 
            background: green; 
            color: white; 
            border: none; 
            cursor: pointer; 
            border-radius:6px;
        }
        button:hover { background: darkgreen; }
        .alert { padding: 10px; margin-top: 10px; border-radius:6px; }
        .success { background: #c8f7c5; color: green; }
        .error { background: #f7c5c5; color: red; }
    </style>
</head>
<body>

<div class="wrap">
  <!-- Sidebar -->
  <aside class="sidebar">
    <div class="logo">Courier CMS — Admin</div>
    <div style="font-size:13px;color:var(--muted);margin-bottom:20px">
      Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'Admin'); ?>
    </div>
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
      <h2 style="text-align:center; color:white;">📩 Send Manual SMS</h2>
      
      <div class="form-container mt-5">
          <?php if($success) echo "<div class='alert success'>$success</div>"; ?>
          <?php if($error) echo "<div class='alert error'>$error</div>"; ?>
          
          <form method="POST">
              <label>📱 Phone Number:</label>
              <input type="text" name="phone_number" placeholder="Enter phone number" required>

              <label>💬 Message:</label>
              <textarea name="message" rows="4" placeholder="Enter your message" required></textarea>

              <button type="submit">Send SMS</button>
          </form>
      </div>
  </div>
</div>

</body>
</html>
