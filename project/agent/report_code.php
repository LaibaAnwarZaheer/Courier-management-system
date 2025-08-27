<?php
session_start();
// Sirf agent ke liye access
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'agent') {
    header("Location: ../login.php");
    exit();
}

// Agar branch session mein nahi hai toh error show karein
if (!isset($_SESSION['branch']) || empty($_SESSION['branch'])) {
    die("Error: Your branch is not set in the system. Please contact administrator.");
}

header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="courier_report.xls"');
header('Cache-Control: max-age=0');

include '../db.php';

// Agent ki branch session se lekar aayega
$agent_branch = trim($_SESSION['branch']);

// Get filter values
$city = $agent_branch; // Agent ki branch forced hogi
$dateInput = isset($_GET['date']) ? trim($_GET['date']) : '';
$statusFilter = isset($_GET['status']) ? trim($_GET['status']) : '';

// Convert date input to YYYY-MM-DD format agar date input diya ho
$date = '';
if (!empty($dateInput)) {
    $timestamp = strtotime($dateInput);
    if ($timestamp !== false) {
        $date = date('Y-m-d', $timestamp);
    } else {
        $date = $dateInput;
    }
}

// Base query - sirf agent ki branch ke records dikhayega
$query = "SELECT id, consignment_no, sender_name, sender_contact, sender_city, receiver_name, receiver_contact, receiver_city, weight, price, status, created_at 
          FROM courier 
          WHERE (sender_city = '" . mysqli_real_escape_string($conn, $city) . "' 
          OR receiver_city = '" . mysqli_real_escape_string($conn, $city) . "')";

// Date filter agar diya ho
if (!empty($date)) {
    $query .= " AND DATE(created_at) = '" . mysqli_real_escape_string($conn, $date) . "'";
}

// Status filter agar diya ho
if (!empty($statusFilter)) {
    $query .= " AND status = '" . mysqli_real_escape_string($conn, $statusFilter) . "'";
}

$result = mysqli_query($conn, $query);

// Check if any rows found
if (mysqli_num_rows($result) == 0) {
    $message = "No data found for your branch (" . htmlspecialchars($city) . ")";
    if (!empty($date)) $message .= " on date " . htmlspecialchars($date);
    if (!empty($statusFilter)) $message .= " with status " . htmlspecialchars($statusFilter);
    echo $message;
    exit();
}

// Print Excel Table Headers
echo "<table border='1'>";
echo "<tr>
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
</tr>";

// Output data rows
while ($row = mysqli_fetch_assoc($result)) {
    // Format date to readable form
    $formattedDate = date("d-m-Y h:i A", strtotime($row['created_at']));
    
    echo "<tr>";
    echo "<td>" . $row['id'] . "</td>";
    echo "<td>" . $row['consignment_no'] . "</td>";
    echo "<td>" . $row['sender_name'] . "</td>";
    echo "<td>" . $row['sender_contact'] . "</td>";
    echo "<td>" . $row['sender_city'] . "</td>";
    echo "<td>" . $row['receiver_name'] . "</td>";
    echo "<td>" . $row['receiver_contact'] . "</td>";
    echo "<td>" . $row['receiver_city'] . "</td>";
    echo "<td>" . $row['weight'] . "</td>";
    echo "<td>" . $row['price'] . "</td>";
    echo "<td>" . $row['status'] . "</td>";
    echo "<td>" . $formattedDate . "</td>";
    echo "</tr>";
}

echo "</table>";
?>