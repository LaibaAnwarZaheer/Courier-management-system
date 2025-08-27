<?php
session_start();
include '../db.php';
include 'sms_function.php';
include '../include_files/sidebar.php';
$showPopup = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Form data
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
    $status = $_POST['status'];
    $created_at = date('Y-m-d H:i:s');

    // Insert query
    $sql = "INSERT INTO courier (
        consignment_no, sender_name, sender_contact, sender_city,
        receiver_name, receiver_contact, receiver_city,
        weight, price, status, created_at
    ) VALUES (
        '$consignment_no', '$sender_name', '$sender_contact', '$sender_city',
        '$receiver_name', '$receiver_contact', '$receiver_city',
        '$weight', '$price', '$status', '$created_at'
    )";

    if (mysqli_query($conn, $sql)) {
        $showPopup = true;

        // SMS bhejna
        $msg = "Your courier with consignment no $consignment_no has been booked successfully.";
        $smsResponse = sendSMS($receiver_contact, $msg, false);
    //    echo "<pre>SMS Response: " . $smsResponse . "</pre>";
    } else {
        // Agar insert me error ho to yahan handle kar sakti ho
        // echo "Error: " . mysqli_error($conn);
    }
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Courier</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="../css/style.css">
    <style>
        /* body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
        } */
            :root{
      --bg: #697992ff;
      --card: #233353ff;
      --muted: #9ca4b1ff;
      --accent: #3b82f6;
      --accent-2: #06b6d4;
      --radius: 12px;
      --text: #dde6f0ff;
    }
    *{
        box-sizing:border-box;
    }
    body{
    margin:0;
    font-family:Inter, Poppins, Arial;
    background:var(--bg);color:var(--text);
    min-height:100vh;
}
        .form-box {
            width: 500px;
            margin: 50px auto;
            background: var(--card);
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
            height: 802px;
        }
        .form-box h2 {
            text-align: center;
            margin-bottom: 25px;
        }
        input, select, button {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;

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
        .sidebar{
          margin-top: -20px !important;
    margin-left: -12px !important;
        }
        button {
            background-color: #007bff;
            color: white;
            font-weight: bold;
            cursor: pointer;
            margin-bottom: 10px;
        }
        button:hover {
            background-color: #0056b3;
        }
       
       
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

    <div class="form-box">
        <h2>Add New Courier</h2>
        <form method="POST">
            <input type="text" name="sender_name" placeholder="Sender Name" required>
            <input type="text" name="sender_contact" placeholder="Sender Contact" required>
            <input type="text" name="sender_city" placeholder="Sender City" required>
            <input type="text" name="receiver_name" placeholder="Receiver Name" required>
            <input type="text" name="receiver_contact" placeholder="Receiver Contact" required>
            <input type="text" name="receiver_city" placeholder="Receiver City" required>
              <!-- weight dropdown -->
            <div class="form-group">
             <div style="display: flex; gap: 5px;">
            <input type="number" name="weight_value"  placeholder="Enter weight" required>
        <select  name="weight_unit" step="0.01" required>
            <option value="kg">kg</option>
            <option value="g">g</option>
            <option value="lit">lit</option>
        </select>
    </div>
</div>
         <!-- end -->

            <input type="number" name="price" placeholder="Price (PKR)" required>

            <!-- 👇 Status Dropdown -->
            <select name="status" required>
                <option value="" selected>-- Select Status --</option>
                <option value="Pending" >Pending</option>
                <option value="In Transit">In Transit</option>
                <option value="Delivered">Delivered</option>
                <option value="Cancelled">Cancelled</option>
            </select>

            <button type="submit">Add Courier</button>
        </form>
    </div>
</body>
</html>
