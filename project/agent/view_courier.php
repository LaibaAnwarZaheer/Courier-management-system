<?php
session_start();
include '../db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'agent') {
    header("Location: ../login.php");
    exit();
}

$branch = $_SESSION['branch'] ?? '';

$sql = "SELECT * FROM courier 
        WHERE sender_city = '$branch' OR receiver_city = '$branch'
        ORDER BY id ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>View Couriers</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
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
      font-family:Inter, Poppins, Arial !important;
      background:var(--bg);color:var(--text);
      min-height:100vh;
      display: flex;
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
    margin-bottom: 20px;
    }
    .logo{
        font-weight:650;
        font-size:16px;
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

    /* Main Content */
    .content{
      flex:1;
      padding:20px;
    }
    h2 {
        text-align: center;
        margin: 20px 0;
        color: #fff;
    }
    .search-bar {
        width: 40%;
        display: flex;
        gap: 10px;
        margin: 20px auto;
    }
    .table-container {
        width: 100%;
        margin: auto;
    }
    .elegant-table {
        width: 100%;
        border-collapse: collapse;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
        font-size: 14px; /* font normal hi rakha */
    }
    .elegant-table th {
        background-color: #2f3542;
        color: white;
        padding: 6px;   /* padding kam */
    }
    .elegant-table td {
        padding: 5px;   /* padding kam */
        border-bottom: 1px solid #e0e0e0;
        text-align: center;
    }
    .elegant-table tbody tr:hover td {
        background-color: #f1f6f9 !important;
        cursor: pointer;
    }
    .my-btn {
        padding: 4px 10px;
        background-color: #ffc107;
        color: #000;
        border: none;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
    }
    .my-btn:hover { background-color: #e0a800; }
    .status-badge {
        padding: 3px 8px;
        border-radius: 5px;
        color: white;
        font-size: 12px;
    }
    .status-pending { background: #ffa502; }
    .status-transit { background: #1e90ff; }
    .status-delivered { background: #2ed573; }
    .status-cancelled { background: #d63031; }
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

 <!-- Content -->
 <div class="content">
    <div class="search-bar">
        <input type="text" id="searchInput" class="form-control" placeholder="Search courier...">
        <button id="searchBtn" class="btn btn-primary">Search</button>
    </div>
    <h2>All Couriers (<?= htmlspecialchars($branch) ?> Branch)</h2>

    <div class="table-container">
    <table class="table elegant-table">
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
            <td><a href="update_courier.php?id=<?= $row['id']; ?>" class="my-btn">Edit</a></td>
        </tr>
        <?php $id++; } ?>
        </tbody>
    </table>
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
