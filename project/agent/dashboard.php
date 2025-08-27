<?php
session_start();
include '../db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'agent') {
    header('Location: ../login.php');
    exit();
}

// Ensure branch exists in session
$branch = $_SESSION['branch'] ?? 'Unknown';

// Live counts from DB (branch-wise)
$q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM courier WHERE sender_city='$branch' OR receiver_city='$branch'");
$totalCouriers = mysqli_fetch_assoc($q)['total'] ?? 0;

$q = mysqli_query($conn, "SELECT COUNT(*) AS pending FROM courier WHERE (sender_city='$branch' OR receiver_city='$branch') AND status='Pending'");
$pending = mysqli_fetch_assoc($q)['pending'] ?? 0;

$q = mysqli_query($conn, "SELECT COUNT(*) AS transit FROM courier WHERE (sender_city='$branch' OR receiver_city='$branch') AND status='In Transit'");
$transit = mysqli_fetch_assoc($q)['transit'] ?? 0;

$q = mysqli_query($conn, "SELECT COUNT(*) AS delivered FROM courier WHERE (sender_city='$branch' OR receiver_city='$branch') AND status='Delivered'");
$delivered = mysqli_fetch_assoc($q)['delivered'] ?? 0;

$q = mysqli_query($conn, "SELECT COUNT(*) AS cancelled FROM courier WHERE (sender_city='$branch' OR receiver_city='$branch') AND status='Cancelled'");
$cancelled = mysqli_fetch_assoc($q)['cancelled'] ?? 0;

// Agents and Customers counts
$q = mysqli_query($conn, "SELECT COUNT(*) AS agent FROM agent");
$agents = mysqli_fetch_assoc($q)['agent'] ?? 0;

$q = mysqli_query($conn, "SELECT COUNT(*) AS customers FROM customers");
$customers = mysqli_fetch_assoc($q)['customers'] ?? 0;

// Last 6 branch-wise couriers
$lastCouriersRes = mysqli_query($conn, "SELECT * FROM courier WHERE sender_city='$branch' OR receiver_city='$branch' ORDER BY id DESC LIMIT 6");
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Agent Dashboard — Branch: <?= htmlspecialchars($branch) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    :root{
      --bg: #697992ff; --card: #233353ff; --muted: #9ca4b1ff;
      --accent: #3b82f6; --accent-2: #06b6d4; --radius: 12px; --text: #dde6f0ff;
    }
    *{box-sizing:border-box;}
    body{margin:0;font-family:Inter, Poppins, Arial; background:var(--bg); color:var(--text);}
    .wrap{display:flex; gap:20px; padding:20px;}
    .sidebar{width:260px; background:linear-gradient(180deg,#071129,#081426); padding:22px; border-radius:12px;}
    .logo{font-weight:700; font-size:18px; color:var(--accent); margin-bottom:16px;}
    .nav-link{display:block;color:var(--muted);padding:10px;border-radius:8px;text-decoration:none;margin-bottom:6px;}
    .nav-link:hover{background:#0f2238;color:var(--text);}
    .main{flex:1;}
    .top{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;}
    .search{max-width:420px;}
    #searchBox::placeholder { color:white; opacity:1; }
.cards{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:14px;margin-bottom:18px;}
    .card{background:var(--card);padding:14px;border-radius:var(--radius); box-shadow:0 6px 20px rgba(2,6,23,0.6);}
    .card h4{margin:0;font-size:13px;color: whitesmoke;}
    .card .num{font-weight:700;font-size:20px;margin-top:8px;color: var(--accent);}
    .table-wrap{background:var(--card); padding:12px;border-radius:12px;}
    #statusChart {max-width: 500px; max-height: 500px; width:100%; height:auto;}
    .chart-container {display:flex; justify-content:center; align-items:center;}
    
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
    @media (max-width:900px){.wrap{flex-direction:column} .sidebar{width:100%;}}
  </style>
</head>
<body>
<div class="wrap container-fluid">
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

  <main class="main">
    <div class="top">
    <h3>Status Count</h3>
      <div class="d-flex align-items-center" style="gap:10px">
        <input class="form-control search" id="searchBox" placeholder="Search..." style="background:#071226;color:white; border:1px solid #0f2238">
        <button class="btn btn-sm btn-outline-light" onclick="location.href='profile.php'">Profile</button>
      </div>
    </div>

    <div class="cards">
      <div class="card"><h4>Total Couriers</h4><div class="num"><?= $totalCouriers ?></div></div>
      <div class="card"><h4>Pending</h4><div class="num"><?= $pending ?></div></div>
      <div class="card"><h4>In Transit</h4><div class="num"><?= $transit ?></div></div>
      <div class="card"><h4>Delivered</h4><div class="num"><?= $delivered ?></div></div>
      <div class="card"><h4>Cancelled</h4><div class="num"><?= $cancelled ?></div></div>
      <div class="card"><h4>Agents</h4><div class="num"><?= $agents ?></div></div>
      <div class="card"><h4>Customers</h4><div class="num"><?= $customers ?></div></div>
    </div>


     <div class="table-wrap mb-3">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 style="margin:0">Status Breakdown</h5>
        <a class="btn btn-sm btn-outline-light" href="view_courier.php">View all</a>
      </div>
      <div class="chart-container">
      <canvas id="statusChart" height="100" width="100"></canvas>
    </div>
    </div>
    <br>
    <div class="table-wrap">
    <div class="d-flex justify-content-between align-items-center mb-2">
    <h5>Last 6 Couriers — Branch: <?= htmlspecialchars($branch) ?></h5>
        <a class="btn btn-sm btn-outline-light" href="view_courier.php" >View all</a>
    </div>
      <div class="table-container">
      <table class="table elegant-table text-center">
        <thead>
          <tr>
          <th>Id</th>  <th>Consignment No</th><th>Sender</th><th>Receiver</th><th>Weight</th><th>Price</th><th>Status</th><th>Created At</th>
          </tr>
        </thead>
        <tbody>
        <?php
        $n=1;
        while($row = mysqli_fetch_assoc($lastCouriersRes)): 
    $statusClass = '';
    if ($row['status'] == 'Pending') $statusClass = 'status-pending';
    elseif ($row['status'] == 'In Transit') $statusClass = 'status-transit';
    elseif ($row['status'] == 'Delivered') $statusClass = 'status-delivered';
    elseif ($row['status'] == 'Cancelled') $statusClass = 'status-cancelled';
?>
    <tr>
      <td><?php echo $n++; ?></td>
      <td><?= $row['consignment_no'] ?></td>
      <td><?= $row['sender_name'] ?> (<?= $row['sender_city'] ?>)</td>
      <td><?= $row['receiver_name'] ?> (<?= $row['receiver_city'] ?>)</td>
      <td><?= $row['weight'] ?></td>
      <td><?= $row['price'] ?></td>
      <td><span class="status-badge <?= $statusClass ?>"><?= $row['status']; ?></span></td>
      <td><?= $row['created_at'] ?></td>
    </tr>
<?php
$n++;
endwhile; ?>

        </tbody>
      </table>
    </div>
    </div>
    

  </main>
</div>

<script>
const pending = <?= (int)$pending ?>;
const transit = <?= (int)$transit ?>;
const delivered = <?= (int)$delivered ?>;
const cancelled = <?= (int)$cancelled ?>;

const ctx = document.getElementById('statusChart').getContext('2d');
new Chart(ctx, {
  type: 'doughnut',
  data: {
    labels: ['Pending','In Transit','Delivered','Cancelled'],
    datasets: [{
      data: [pending, transit, delivered, cancelled],
      backgroundColor: ['#f59e0b','#06b6d4','#10b981','#ef4444'],
      borderColor: '#071226',
      borderWidth: 1
    }]
  },
  options: { plugins:{legend:{labels:{color:'#cbd5e1'}}} }
});
</script>

</body>
</html>
