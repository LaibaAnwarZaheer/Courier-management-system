<?php
session_start();
include '../db.php';
include '../sms/sms_function.php';
// include '../include_files/sidebar.php';
$showPopup = false;

// Ensure agent is logged in
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'agent') {
    header("Location: ../login.php");
    exit();
}

// Fetch agent branch from session
$agent_branch = $_SESSION['branch'] ?? '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $sender_name = $_POST['sender_name'];
    $sender_contact = $_POST['sender_contact'];
    $sender_city = $_POST['sender_city'];
    $receiver_name = $_POST['receiver_name'];
    $receiver_contact = $_POST['receiver_contact'];
    $receiver_city = $_POST['receiver_city'];
    $weight_value = $_POST['weight_value'];
    $weight_unit = $_POST['weight_unit'];
    $weight = $weight_value . ' ' . $weight_unit;
    $price = $_POST['price'];
    $consignment_no = uniqid("CN");
    $status = $_POST['status']; // From dropdown
    $created_at = date('Y-m-d H:i:s');

    // Insert query including branch
    $sql = "INSERT INTO courier (
        consignment_no, sender_name, sender_contact, sender_city,
        receiver_name, receiver_contact, receiver_city,
        weight, price, status, created_at, branch
    ) VALUES (
        '$consignment_no', '$sender_name', '$sender_contact', '$sender_city',
        '$receiver_name', '$receiver_contact', '$receiver_city',
        '$weight', '$price', '$status', '$created_at', '$agent_branch'
    )";

    if (mysqli_query($conn, $sql)) {
        $showPopup = true;

        // SMS bhejna
        $msg = "Your courier with consignment no $consignment_no has been booked successfully.";
        $smsResponse = sendSMS($receiver_contact, $msg, false);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Courier</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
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
      margin-top: 0px;
      margin-left: 0px;
      height: 1100px; 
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
      display: flex;        /* sidebar + form side by side */
      gap: 20px;
      align-items: flex-start;
    }

    /* Main content */
    .main-content{
      flex:1;
      background:var(--bg);
      border-radius:12px;
      padding:20px;
      color:#000;
      display: flex;
      justify-content: center;
    }
        .form-box { width: 500px; background: var(--card);; padding: 30px; border-radius: 10px; box-shadow: 0px 0px 10px rgba(0,0,0,0.1); }
        .form-box h2 { text-align: center; margin-bottom: 25px; color: var(--text);}
        input, select, button { width: 100%; padding: 12px; margin-top: 10px; border: 1px solid #ccc; border-radius: 6px; }
        button { background-color: #007bff; color: white; font-weight: bold; cursor: pointer; }
        button:hover { background-color: #0056b3; }
    </style>
</head>
<body>
<?php if ($showPopup): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
    icon: 'success',
    title: 'Courier Added!',
    html: 'Courier has been successfully added.<br><small>SMS Status: <?= addslashes($smsResponse) ?></small>',
    showConfirmButton: true
}).then(() => {
    window.location.href = "view_courier.php";
});
</script>
<?php endif; ?>

<div class="wrap">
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

  <div class="main-content">
    <div class="form-box">
        <h2>Add New Courier</h2>
        <form method="POST">
            <input type="text" name="sender_name" placeholder="Sender Name" required>
            <input type="text" name="sender_contact" placeholder="Sender Contact" required>
            <input type="text" name="sender_city" placeholder="Sender City" required>
            <input type="text" name="receiver_name" placeholder="Receiver Name" required>
            <input type="text" name="receiver_contact" placeholder="Receiver Contact" required>
            <input type="text" name="receiver_city" placeholder="Receiver City" required>
            <div style="display: flex; gap: 5px;">
                <input type="number" name="weight_value" placeholder="Enter weight" required>
                <select name="weight_unit" required>
                    <option value="kg">kg</option>
                    <option value="g">g</option>
                    <option value="lit">lit</option>
                </select>
            </div>
            <input type="number" name="price" placeholder="Price (PKR)" required>
            <select name="status" required>
                <option value="" selected>-- Select Status --</option>
                <option value="Pending">Pending</option>
                <option value="In Transit">In Transit</option>
                <option value="Delivered">Delivered</option>
                <option value="Cancelled">Cancelled</option>
            </select>
            <button type="submit">Add Courier</button>
        </form>
    </div>
  </div>
</div>
</body>
</html>
