<?php
session_start();
include '../db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM sms_history ORDER BY sent_at ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>SMS History</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
          --bg: #697992ff;
          --card: #233353ff;
          --muted: #9ca4b1ff;
          --accent: #3b82f6;
          --accent-2: #06b6d4;
          --radius: 12px;
          --text: #dde6f0ff;
        }
        body {
          margin:0;
          font-family:Inter, Poppins, Arial;
          background:var(--bg);
          color:var(--text);
          min-height:100vh;
        }
        * { box-sizing:border-box; }

        /* Wrap layout */
        .wrap {
          display:flex;
          min-height:100vh;
          overflow:hidden;
        }

        /* Sidebar */
        .sidebar {
          width:260px;
          background:linear-gradient(180deg,#071129,#081426);
          padding:22px;
          border-radius:12px;
          margin:18px 20px 18px 20px;
          flex-shrink:0;
          height: 1000px;
          margin-top: 20px;
        }
        .logo {
            font-weight:700;
            font-size:18px;
            color:var(--accent);
            margin-bottom:16px;
        }
        .nav-link {
            display:block;
            color:var(--muted);
            padding:10px;
            border-radius:8px;
            text-decoration:none;
            margin-bottom:6px;
        }
        .nav-link:hover {
            background:#0f2238;
            color:var(--text);
        }

        /* Main content */
        .main-content {
          flex:1;
          background:var(--bg);
          border-radius:12px;
          padding:20px;
          display:flex;
          flex-direction:column;
          overflow:hidden;
        }

        h2 {
          text-align:center;
          margin-bottom:20px;
          color:#fff;
        }

        /* Table container */
        .table-container {
          background: white;
          border-radius: 12px;
          overflow: hidden;
          width: 100%;
          margin: 0 auto;
          color: #000;
          box-shadow: 0 2px 6px rgba(0,0,0,0.1);
        }

        /* Table styling */
        table {
          width:100%;
          border-collapse:collapse;
          margin:0;
          border-spacing:0;
        }
        th {
          background-color:#2f3542 !important;
          color:white;
          padding:8px;
          font-size:13px;
          text-align:center;
        }
        td {
          padding:6px;
          font-size:13px;
          border-bottom:1px solid #e0e0e0;
          border-right:1px solid #e0e0e0;
          text-align:center;
        }
        td:last-child,
        th:last-child {
          border-right:none;
        }
        tbody tr:nth-child(even) {
          background:#f9f9f9;
        }
        tbody tr:hover td {
          background-color:#f1f6f9;
        }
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
        <h2>📜 SMS History</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Phone Number</th>
                        <th>Message</th>
                        <th>Sent At</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= $row['phone_number'] ?></td>
                        <td><?= $row['message'] ?></td>
                        <td><?= $row['sent_at'] ?></td>
                        <td><?= $row['status'] ?></td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>
