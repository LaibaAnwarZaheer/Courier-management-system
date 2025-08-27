<?php
session_start();
include '../db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../login.php");
    exit();
}

if (!isset($_GET['consignment_no'])) {
    die("Invalid Request");
}

$cn = mysqli_real_escape_string($conn, $_GET['consignment_no']);
$sql = "SELECT * FROM courier WHERE consignment_no = '$cn'";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) == 0) {
    die("No record found");
}
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Courier Bill - <?= htmlspecialchars($row['consignment_no']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background:#fff; }
        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
            box-shadow: 0 0 10px rgba(0,0,0,.15);
            font-size: 14px;
            line-height: 22px;
            font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif;
            color: #555;
        }
        .invoice-box h2 { margin-bottom:20px; }
        .table th { background:#f8f9fa; }
    </style>
</head>
<body onload="window.print()">
<div class="invoice-box">
    <h2>📦 Courier Bill</h2>
    <p><b>Consignment No:</b> <?= htmlspecialchars($row['consignment_no']) ?></p>
    <hr>

    <table class="table table-bordered">
        <tr><th colspan="2">Sender Details</th></tr>
        <tr><td>Name</td><td><?= htmlspecialchars($row['sender_name']) ?></td></tr>
        <tr><td>Contact</td><td><?= htmlspecialchars($row['sender_contact']) ?></td></tr>
        <tr><td>City</td><td><?= htmlspecialchars($row['sender_city']) ?></td></tr>
    </table>

    <table class="table table-bordered mt-3">
        <tr><th colspan="2">Receiver Details</th></tr>
        <tr><td>Name</td><td><?= htmlspecialchars($row['receiver_name']) ?></td></tr>
        <tr><td>Contact</td><td><?= htmlspecialchars($row['receiver_contact']) ?></td></tr>
        <tr><td>City</td><td><?= htmlspecialchars($row['receiver_city']) ?></td></tr>
    </table>

    <table class="table table-bordered mt-3">
        <tr><th>Weight</th><td><?= htmlspecialchars($row['weight']) ?> KG</td></tr>
        <tr><th>Price</th><td>Rs <?= htmlspecialchars($row['price']) ?></td></tr>
        <tr><th>Status</th><td><?= htmlspecialchars($row['status']) ?></td></tr>
        <tr><th>Created At</th><td><?= htmlspecialchars($row['created_at']) ?></td></tr>
        <?php if (!empty($row['expected_delivery'])): ?>
        <tr><th>Expected Delivery</th><td><?= htmlspecialchars($row['expected_delivery']) ?></td></tr>
        <?php endif; ?>
    </table>

    <p class="text-center mt-4">--- End of Bill ---</p>
</div>
</body>
</html>
