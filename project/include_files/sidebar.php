
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Dashboard — Dark</title>

  <!-- Bootstrap (optional, for layout) -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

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
    *{
        box-sizing:border-box;
    }
    body{
    margin:0;
    font-family:Inter, Poppins, Arial;
    background:var(--bg);color:var(--text);
    min-height:100vh;
}
    .wrap{
        display:flex;
        gap:20px;
        padding:20px;
    }
    /* sidebar */
    .sidebar{
        width:260px;
        background:linear-gradient(180deg,#071129,#081426);
        padding:22px;
        border-radius:12px;
       margin-top: -14px;
    margin-left: -8px;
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
        /* padding:20px; */
        border-radius:8px;
        text-decoration:none;
        margin-bottom:22px;
        padding-left: 30px;
        font-size: 16px;
    }
    .nav-link:hover{
        background:#0f2238;
        color:var(--text);
    }
   
    
    
    
    /* responsive */
    @media (max-width:900px){
        .wrap{flex-direction:column
        }
        .sidebar{
            width:100%;
        }
    }
  </style>
</head>
<body>
<div class="wrap container-fluid">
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





</body>
</html>
