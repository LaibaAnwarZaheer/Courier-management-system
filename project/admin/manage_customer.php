<?php
session_start();
include '../db.php';

// if (!isset($_SESSION['admin_email'])) {
//     header("Location: login.php");
//     exit();
// }

// Delete Customer
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM customers WHERE id = $id");
    header("Location: manage_customer.php");
    exit();
}

$query = "SELECT * FROM customers";
$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Customers</title>
    <!-- Font Awesome (icons ke liye) -->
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
      padding:24px;
      border-radius:12px;
      margin-top: 20px;
      margin-left: 20px;
      height: 1188px;
    }
    .logo{
        font-weight:700;
        font-size:18px;
        color:var(--accent);
        margin-bottom:20px;
        margin-top: 3px;
    }
 .nav-link{
        display:block;
        color:var(--muted);
        padding:10px;
        border-radius:8px;
        text-decoration:none;
        margin-bottom:13px;
    }
    .nav-link:hover{
        background:#0f2238;
        color:var(--text);
    }
    .nav-link i{
        margin-right: 10px;
    }
    /* Layout */
    .wrap{
      display: flex;
    }

    /* main content */
    .main-content{
        flex:1;
        padding:20px;
    }
    .search-box {
        margin-bottom: 20px;
    }
    input[type="text"] {
        padding: 6px;
        width: 250px;
    }
    button {
        padding: 6px 15px;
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
      font-size:14px;
      border-bottom:1px solid #e0e0e0;
      border-right:1px solid #e0e0e0;
      text-align: center;
      color: black;
    }
    .elegant-table td:last-child,
    .elegant-table th:last-child{
      border-right:none;
    }
    .elegant-table tbody tr:hover td{
      background-color:#f1f6f9;
    }
    a.delete-btn {
        background: red;
        color: white;
        padding: 2px 10px;
        border-radius: 3px;
        text-decoration: none;
    }
    @media (max-width:900px){
        .wrap{flex-direction:column;}
        .sidebar{width:100%;height:auto;}
    }
    </style>
</head>
<body>

<div class="wrap">
    <aside class="sidebar">
        <div class="logo">Courier CMS — Admin</div>
        <div style="font-size:13px;color:var(--muted);margin-bottom:25px">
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

    <div class="main-content">
        

       <div class="search-box" style="display:flex;justify-content:flex-end;margin-bottom:15px;">
    <input type="text" id="searchInput" placeholder="Search by any field" 
        style="padding: 8px 12px; font-size: 14px; border-radius: 6px; border: 1px solid #ccc; width: 195px;">
    <button id="searchBtn" 
        style="margin-left: 8px; width:72px; font-size: 14px; border-radius: 6px; background-color: #007bff; color: white; border: none; cursor: pointer;">
        Search
    </button>
</div>

    <h2 style="text-align:center;">Manage Customers</h2>



    <div class="table-container">
     <table class="table elegant-table text-center">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>City</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($result) > 0) { ?>
                    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['name'] ?></td>
                            <td><?= $row['email'] ?></td>
                            <td><?= $row['phone'] ?></td>
                            <td><?= $row['address'] ?></td>
                            <td><?= $row['city'] ?></td>
                            <td>
                                <a href="manage_customer.php?delete=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Delete this customer?');">Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                <?php } else { ?>
                    <tr>
                        <td colspan="7">No customers found.</td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    const searchInput = document.getElementById('searchInput');
    const searchBtn = document.getElementById('searchBtn');
    const table = document.querySelector('table tbody');
    const rows = table.getElementsByTagName('tr');

    function filterTable() {
        const filter = searchInput.value.toLowerCase();

        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            const cells = row.getElementsByTagName('td');
            let found = false;

            for (let j = 0; j < cells.length - 1; j++) {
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
