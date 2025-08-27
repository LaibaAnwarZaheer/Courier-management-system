<?php
// dashboard.php (admin)
// START: only one session_start at the very top
session_start();
include '../db.php'; // adjust path if needed

// session / role check
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header('Location: ../login.php');
    exit();
}

// Live counts from DB
$q = mysqli_query($conn, "SELECT COUNT(*) AS total FROM courier");
$totalCouriers = mysqli_fetch_assoc($q)['total'] ?? 0;

$q = mysqli_query($conn, "SELECT COUNT(*) AS pending FROM courier WHERE status='Pending'");
$pending = mysqli_fetch_assoc($q)['pending'] ?? 0;

$q = mysqli_query($conn, "SELECT COUNT(*) AS transit FROM courier WHERE status='In Transit'");
$transit = mysqli_fetch_assoc($q)['transit'] ?? 0;

$q = mysqli_query($conn, "SELECT COUNT(*) AS delivered FROM courier WHERE status='Delivered'");
$delivered = mysqli_fetch_assoc($q)['delivered'] ?? 0;

$q = mysqli_query($conn, "SELECT COUNT(*) AS cancelled FROM courier WHERE status='Cancelled'");
$cancelled = mysqli_fetch_assoc($q)['cancelled'] ?? 0;

// Agents and Customers - adjust table/column names if yours are different
$q = mysqli_query($conn, "SELECT COUNT(*) AS agent FROM agent");
$agents = mysqli_fetch_assoc($q)['agent'] ?? 0;

$q = mysqli_query($conn, "SELECT COUNT(*) AS customers FROM customers");
$customers = mysqli_fetch_assoc($q)['customers'] ?? 0;
?>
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
*{ box-sizing:border-box; margin:0; padding:0; }
body{
  font-family: Inter, Poppins, Arial;
  background:var(--bg);
  color:var(--text);
  min-height:100vh;
}

/* wrapper layout */
.wrap{
  display:flex;
  gap:20px;
  padding:20px;
}
.sidebar{
  width:260px;
  background:linear-gradient(180deg,#071129,#081426);
  padding:22px;
  border-radius:12px;
  flex-shrink:0;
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
  transition:.2s;
}
.nav-link:hover{
  background:#0f2238;
  color:var(--text);
}

/* main area */
.main{ flex:1; }
.top{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:18px;
  flex-wrap:wrap;
  gap:10px;
}
.search{
  /* max-width:420px; */
  background:#071226;
  color:white;
  border:1px solid #0f2238;
}
#searchBox::placeholder { color:white; opacity:1; }

/* cards */
.cards{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(180px,1fr));
  gap:14px;
  margin-bottom:18px;
}
.card{
  background:var(--card);
  padding:14px;
  border-radius:var(--radius);
  box-shadow:0 6px 20px rgba(2,6,23,0.6);
}
.card h4{
  margin:0;
  font-size:13px;
  color:whitesmoke;
}
.card .num{
  font-weight:700;
  font-size:20px;
  margin-top:8px;
  color:var(--accent);
}

/* actions */
.actions{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(140px,1fr));
  gap:12px;
  margin-bottom:18px;
}
.action{
  background:#071625;
  padding:12px;
  border-radius:10px;
  text-align:center;
  cursor:pointer;
  transition:.2s;
}
.action:hover{ background:#0f2238; }
.action i{
  font-size:20px;
  margin-bottom:8px;
  color:var(--accent);
}

/* table + chart */
.table-wrap{
  background:var(--card);
  padding:12px;
  border-radius:12px;
  /* margin-bottom:18px; */
}
.chart-container{
  display:flex;
  justify-content:center;
  align-items:center;
}
 #statusChart {max-width: 500px; max-height: 500px; width:100%; height:auto;}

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
/* responsive */
@media (max-width:900px){
  .wrap{ flex-direction:column; }
  .sidebar{ width:100%; }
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

  <main class="main">
    <div class="top">
      <h3>Status Count</h3>
      <div class="d-flex"  style="gap:10px">
        <input class="form-control search" id="searchBox" placeholder="Search..." style="background:#071226;color:white; border:1px solid #0f2238">
        <button class="btn btn-sm btn-outline-light" onclick="location.href='profile.php'">Profile</button>
      </div>
    </div>

    <div class="cards">
      <div class="card">
        <h4>Total Couriers</h4>
        <div class="num"><?php echo $totalCouriers; ?></div>
      </div>
      <div class="card">
        <h4>Pending</h4>
        <div class="num"><?php echo $pending; ?></div>
      </div>
      <div class="card">
        <h4>In Transit</h4>
        <div class="num"><?php echo $transit; ?></div>
      </div>
      <div class="card">
        <h4>Delivered</h4>
        <div class="num"><?php echo $delivered; ?></div>
      </div>
      <div class="card">
        <h4>Cancelled</h4>
        <div class="num"><?php echo $cancelled; ?></div>
      </div>
      <div class="card">
        <h4>Agents</h4>
        <div class="num"><?php echo $agents; ?></div>
      </div>
      <div class="card">
        <h4>Customers</h4>
        <div class="num"><?php echo $customers; ?></div>
      </div>
    </div>

    <div class="actions">
      <div class="action" onclick="location.href='add_courier.php'"><i class="fa-solid fa-plus"></i><div>Add Courier</div></div>
      <div class="action" onclick="location.href='view_courier.php'"><i class="fa-solid fa-box"></i><div>View Couriers</div></div>
      <div class="action" onclick="location.href='send_sms.php'"><i class="fa-solid fa-sms"></i><div>Send SMS</div></div>
      <div class="action" onclick="location.href='manage_customer.php'"><i class="fa-solid fa-user-gear"></i><div>Manage Customers</div></div>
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

    <div class="table-wrap">
      <div class="d-flex justify-content-between align-items-center mb-2">
        <h5 style="margin:0">Latest Couriers</h5>
        <a class="btn btn-sm btn-outline-light" href="view_courier.php">View all</a>
      </div>
      <div class="table-container">
      <table class="table elegant-table text-center">
          <thead>
            <tr>
              <th>Id</th><th>Consignment</th><th>Sender</th><th>Receiver</th><th>Weight</th><th>Price</th><th>Status</th><th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
// show last 6 courier rows
$res = mysqli_query($conn, "SELECT * FROM courier ORDER BY id DESC LIMIT 6");
$n = 1;
while ($r = mysqli_fetch_assoc($res)):
    // Status class logic
    $status = strtolower($r['status']);
    $statusClass = '';
    if ($status == 'pending') $statusClass = 'status-pending';
    elseif ($status == 'in transit') $statusClass = 'status-transit';
    elseif ($status == 'delivered') $statusClass = 'status-delivered';
    elseif ($status == 'cancelled') $statusClass = 'status-cancelled';
?>
<tr>
  <td><?php echo $n++; ?></td>
  <td><?php echo htmlspecialchars($r['consignment_no']); ?></td>
  <td><?php echo htmlspecialchars($r['sender_name']); ?></td>
  <td><?php echo htmlspecialchars($r['receiver_name']); ?></td>
  <td><?php echo htmlspecialchars($r['weight']); ?></td>
  <td>Rs. <?php echo htmlspecialchars($r['price']); ?></td>

  <td>
    <span class="status-badge <?php echo $statusClass; ?>">
      <?php echo htmlspecialchars($r['status']); ?>
    </span>
  </td>

  <td>
    <a href="update_courier.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-primary">Edit</a>
  </td>
</tr>
<?php endwhile; ?>

          </tbody>
        </table>
      </div>
    </div>

  </main>
</div>

<script>
  // chart data from PHP
  const pending = <?php echo (int)$pending; ?>;
  const transit = <?php echo (int)$transit; ?>;
  const delivered = <?php echo (int)$delivered; ?>;
  const cancelled = <?php echo (int)$cancelled; ?>;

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
    options: {
      plugins:{legend:{labels:{color:'#cbd5e1'}}}
    }
  });

  // small UI search (client-side only)
  document.getElementById('searchBox')?.addEventListener('input', function(e){
    const q = e.target.value.toLowerCase();
    document.querySelectorAll('.table-wrap tbody tr').forEach(row=>{
      row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
    });
  });
</script>

</body>
</html>
