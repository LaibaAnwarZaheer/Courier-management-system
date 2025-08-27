<?php
session_start();
include '../db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM sms_history ORDER BY sent_at ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>SMS History</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        table { width: 100%; border-collapse: collapse; }
        table, th, td { border: 1px solid #ccc; }
        th, td { padding: 8px; text-align: left; }
    </style>
</head>
<body>
<h2>📜 SMS History</h2>
<table>
    <tr>
        <th>ID</th>
        <th>Phone Number</th>
        <th>Message</th>
        <th>Sent At</th>
        <th>Status</th>
    </tr>
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['phone_number'] ?></td>
            <td><?= $row['message'] ?></td>
            <td><?= $row['sent_at'] ?></td>
            <td><?= $row['status'] ?></td>
        </tr>
    <?php } ?>
</table>
</body>
</html>
