<?php
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'agent') {
    header("Location: ../login.php");
    exit();
}

$agent_branch = $_SESSION['branch'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Download Courier Report (Agent)</title>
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
          padding:40px;
          display:flex;
          justify-content:center;
          align-items:flex-start;
        }
        .form-card {
            width: 500px;
            background: var(--card);
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 0 20px rgba(0,0,0,0.15);
        }
        h2 {
            margin-bottom: 15px;
            text-align: center;
            color: #007bff;
        }
        .branch-heading {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            color: #28a745;
            margin-bottom: 25px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }
        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: white;
        }
        input[type=date],
        select {
            width: 100%;
            padding: 8px 10px;
            margin-bottom: 20px;
            border: 1.5px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
        }
        input[type=date]:focus,
        select:focus {
            border-color: #007bff;
            outline: none;
        }
        button {
            width: 100%;
            background: #007bff;
            border: none;
            padding: 12px;
            color: white;
            font-weight: 700;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
        }
        button:hover {
            background: #0056b3;
        }
        .note {
            font-size: 14px;
            color: #ec4242ff;
            text-align: center;
            margin-top: 15px;
        }
    </style>
</head>
<body>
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
        <div class="form-card">
            <h2>Download Courier Report</h2>
            
            <!-- Agent Branch -->
            <div class="branch-heading">
                Your Branch: <?php echo htmlspecialchars($agent_branch); ?>
            </div>

            <form method="GET" action="report_code.php">
                <label for="date">Select Date (Optional):</label>
                <input type="date" id="date" name="date" />

                <label for="status">Filter by Status (Optional):</label>
                <select id="status" name="status">
                    <option value="">Select Status</option>
                    <option value="pending">Pending</option>
                    <option value="in transit">In Transit</option>
                    <option value="delivered">Delivered</option>
                    <option value="cancelled">Cancelled</option>
                </select>

                <input type="hidden" id="city" name="city" value="<?php echo htmlspecialchars($agent_branch); ?>" />

                <button type="submit" name="download" value="1">Download Report</button>
            </form>
            
            <p class="note">* You can only download reports for your branch (<?php echo htmlspecialchars($agent_branch); ?>).</p>
        </div>
     </div>
</body>
</html>
