<?php
session_start();
include '../db.php';
include '../include_files/sidebar.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['delete_id'])) {
    $delete_id = (int)$_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM agent WHERE id=$delete_id");
    header("Location: manage_agent.php");
    exit();
}

$res = mysqli_query($conn, "SELECT * FROM agent ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>Manage Agents</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" />
<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
<style>
  /* body {
    background: #121620;
    color: #f0f0f5;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    padding: 30px 20px;
  } */
       body{
    margin:0;
    font-family:Inter, Poppins, Arial;
    background:var(--bg);color:var(--text);
    min-height:100vh;
  }
  /* sidebar */
    .sidebar{
        width:260px;
        background:linear-gradient(180deg,#071129,#081426);
        padding:22px;
        border-radius:12px;
       margin-top: 0px;
    margin-left: 8px;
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
        padding:10px;
        border-radius:8px;
        text-decoration:none;
        margin-bottom:6px;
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
  .container {
    max-width: 900px;
    /* margin: auto; */
  }
  h2 {
    margin-bottom: 20px;
    font-weight: 700;
    letter-spacing: 1px;
  }
  .btn-primary, .btn-danger {
    border-radius: 8px;
    transition: background-color 0.3s ease;
  }
  .btn-primary:hover {
    background-color: #0047ab;
  }
  .btn-danger:hover {
    background-color: #b00020;
  }
  table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 8px;
  }
  thead tr {
    background: white;
    color: #0f284dff;
  }
  thead th {
    padding: 12px 15px;
    font-weight: 600;
    text-align: left;
  }
  tbody tr {
    background: #1e2631;
    box-shadow: 0 2px 5px rgb(0 0 0 / 0.3);
    transition: transform 0.2s ease;
  }
  tbody tr:hover {
    transform: scale(1.02);
    background: #2a3b55;
  }
  tbody td {
    padding: 12px 15px;
    vertical-align: middle;
  }
  tbody td.actions {
    text-align: center;
  }
  a.btn {
    padding: 6px 10px;
    font-size: 14px;
  }
</style>
</head>
<body>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <center><h2 style="color: #081426;">Manage Agents</h2></center>
    <a href="add_agent.php" class="btn btn-success btn-sm shadow-sm">
      <i class="fa fa-plus me-1"></i> Add New Agent
    </a>
  </div>

  <table>
    <thead>
      <tr>
        <th>#</th>
        <th>Name</th>
        <th>Email</th>
        <th>Password</th>
        <th>City</th>
        <th class="actions">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $id = 1;
      while ($row = mysqli_fetch_assoc($res)): ?>
      <tr>
        <td><?php echo $id++; ?></td>
        <td><?php echo htmlspecialchars($row['name']); ?></td>
        <td><?php echo htmlspecialchars($row['email']); ?></td>
        <td><?php echo htmlspecialchars($row['password']); ?></td>
        <td><?php echo htmlspecialchars($row['city']); ?></td>
        <td>
                 <a href="edit_agent.php?id=<?php echo $row['id']; ?>" class="btn btn-primary btn-sm" title="Edit Agent">
            <i class="fa fa-pen"></i>
          </a>
          <a href="manage_agent.php?delete_id=<?php echo $row['id']; ?>" onclick="return confirm('Delete this agent?')" class="btn btn-danger btn-sm" title="Delete Agent">
            <i class="fa fa-trash"></i>
          </a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</div>

</body>
</html>
