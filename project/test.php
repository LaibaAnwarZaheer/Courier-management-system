<!-- ====== Sidebar CSS ====== -->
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
.sidebar{
  width:260px;
  background:linear-gradient(180deg,#071129,#081426);
  padding:22px;
  border-radius:12px;
  color: var(--text);
  font-family:Inter, Poppins, Arial, sans-serif;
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
  transition: background 0.2s ease, color 0.2s ease;
}
.nav-link:hover{
  background:#0f2238;
  color:var(--text);
}
@media (max-width:900px){
  .sidebar{
    width:100%;
  }
}
</style>

<!-- ====== Sidebar HTML ====== -->
<aside class="sidebar">
  <div class="logo">Courier CMS — Admin</div>
  <div style="font-size:13px;color:var(--muted);margin-bottom:12px">
    Welcome, Admin
  </div>
  <a class="nav-link" href="dashboard.php"><i class="fa-solid fa-gauge-high me-2"></i> Dashboard</a>
  <a class="nav-link" href="add_courier.php"><i class="fa-solid fa-plus me-2"></i> Add Courier</a>
  <a class="nav-link" href="view_courier.php"><i class="fa-solid fa-box me-2"></i> View Couriers</a>
  <a class="nav-link" href="add_agent.php"><i class="fa-solid fa-user-plus me-2"></i> Add Agent</a>
  <a class="nav-link" href="manage_agent.php"><i class="fa-solid fa-users me-2"></i> Manage Agents</a>
  <a class="nav-link" href="report_form.php"><i class="fa-solid fa-file-arrow-down me-2"></i> Reports</a>
  <a class="nav-link" href="../logout.php"><i class="fa-solid fa-right-from-bracket me-2"></i> Logout</a>
</aside>

<!-- Font Awesome for icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
