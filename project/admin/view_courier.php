<?php
session_start();
include '../db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
   header("Location: ../login.php");
   exit();
}

$sql = "SELECT * FROM courier ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>View Couriers</title>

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
      background:var(--bg);color:var(--text);
      min-height:100vh;
    }
    *{box-sizing:border-box;}
    
    /* Sidebar */
    .sidebar{
      width:260px;
      background:linear-gradient(180deg,#071129,#081426);
      padding:22px;
      border-radius:12px;
         margin-top: 20px;
    margin-left: 8px;
      height: 1188px;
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
    /* Layout */
    .wrap{
      display: flex;
    }

    /* Main content */
    .main-content{
      flex:1;
      background:var(--bg);
      border-radius:12px;
      padding:20px;
      color:#000;
    }

    /* Table container */
    .table-container {
      background: white;
      border-radius: 12px;
      overflow: hidden;
      width: calc(100% - 20px);
      margin: 0 auto;
    }

    /* Table styling */
    .elegant-table{
      width:100%;
      border-collapse:collapse;
    }
    .elegant-table th{
      background-color:#2f3542;
      color:white;
      padding:6px; /* compact padding */
      font-size:13px;
    }
    .elegant-table td{
      padding:4px; /* compact padding */
      font-size:12px;
      border-bottom:1px solid #e0e0e0;
      border-right:1px solid #e0e0e0;
      text-align: center;
    }
    .elegant-table td:last-child,
    .elegant-table th:last-child{
      border-right:none;
    }
    .elegant-table tbody tr:hover td{
      background-color:#f1f6f9;
    }

    /* Status badge */
    .status-badge{
      padding:4px 10px;
      border-radius:5px;
      color:white;
      font-size:12px;
      display:inline-block;
    }
    .status-pending{background:#ffa502;}
    .status-transit{background:#1e90ff;}
    .status-delivered{background:#2ed573;}
    .status-cancelled{background:#d63031;}
  </style>
</head>
<body>

<div class="wrap container-fluid">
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
    <div style="display:flex;justify-content:flex-end;margin-bottom:15px;">
      <input type="text" id="searchInput" placeholder="Search couriers..." style="padding: 8px 12px; font-size: 14px; border-radius: 6px; border: 1px solid #ccc; width: 195px;">
      <button id="searchBtn" style="margin-left: 8px; width:72px; font-size: 14px; border-radius: 6px; background-color: #007bff; color: white; border: none; cursor: pointer;">Search</button>
    </div>

    <h2 style="color:white;text-align:center;margin-bottom:20px;">All Couriers</h2>

    <div class="table-container">
      <table class="table elegant-table text-center">
        <thead>
          <tr>
            <th>ID</th>
            <th>Consignment No</th>
            <th>Sender Name</th>
            <th>Sender Contact</th>
            <th>Sender City</th>
            <th>Receiver</th>
            <th>Receiver Contact</th>
            <th>Receiver City</th>
            <th>Weight</th>
            <th>Price</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Action</th>
            <th>Delete</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $id = 1;
        while ($row = mysqli_fetch_assoc($result)) {
            $statusClass = '';
            if ($row['status'] == 'Pending') $statusClass = 'status-pending';
            elseif ($row['status'] == 'In Transit') $statusClass = 'status-transit';
            elseif ($row['status'] == 'Delivered') $statusClass = 'status-delivered';
            elseif ($row['status'] == 'Cancelled') $statusClass = 'status-cancelled';
        ?>
          <tr>
            <td><?= $id ?></td>
            <td><?= $row['consignment_no']; ?></td>
            <td><?= $row['sender_name']; ?></td>
            <td><?= $row['sender_contact'] ?></td>
            <td><?= $row['sender_city']; ?></td>
            <td><?= $row['receiver_name']; ?></td>
            <td><?= $row['receiver_contact'] ?></td>
            <td><?= $row['receiver_city']; ?></td>
            <td><?= $row['weight']; ?></td>
            <td>Rs. <?= $row['price']; ?></td>
            <td><span class="status-badge <?= $statusClass ?>"><?= $row['status']; ?></span></td>
            <td><?= $row['created_at']; ?></td>
            <td><a href="update_courier.php?id=<?= $row['id']; ?>" class="btn btn-success btn-sm">Edit</a></td>
            <td><a href="delete_courier.php?delid=<?= $row['id']; ?>" class="btn btn-secondary btn-sm" onclick="return confirm('ARE YOU SURE YOU WANT TO DELETE?')">Delete</a></td>
          </tr>
        <?php
          $id++;
        }
        ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
  const searchInput = document.getElementById('searchInput');
  const searchBtn = document.getElementById('searchBtn');
  const table = document.querySelector('.elegant-table tbody');
  const rows = table.getElementsByTagName('tr');

  function filterTable() {
    const filter = searchInput.value.toLowerCase();
    for (let i = 0; i < rows.length; i++) {
      const row = rows[i];
      const cells = row.getElementsByTagName('td');
      let found = false;
      for (let j = 0; j < cells.length - 2; j++) {
        const cellText = cells[j].textContent.toLowerCase();
        if (cellText.includes(filter)) {
          found = true;
          break;
        }
      }
      row.style.display = found ? '' : 'none';
    }
  }
  searchInput.addEventListener('input', filterTable);
  searchBtn.addEventListener('click', filterTable);
</script>

</body>
</html>
