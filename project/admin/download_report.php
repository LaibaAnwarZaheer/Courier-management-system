<?php
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment;filename="courier_report.xls"');
header('Cache-Control: max-age=0');

include '../db.php';

// Get filter values
$city = isset($_GET['city']) ? trim($_GET['city']) : '';
$dateInput = isset($_GET['date']) ? trim($_GET['date']) : '';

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

// Base query
$query = "SELECT id, consignment_no, sender_name, sender_contact, sender_city, receiver_name, receiver_contact, receiver_city, weight, price, status, created_at FROM courier WHERE 1=1";

// City filter
if (!empty($city)) {
    $cityEscaped = mysqli_real_escape_string($conn, $city);
    $query .= " AND (sender_city = '$cityEscaped' OR receiver_city = '$cityEscaped')";
}

// Date filter
if (!empty($date)) {
    $query .= " AND DATE(created_at) = '" . mysqli_real_escape_string($conn, $date) . "'";
}

$result = mysqli_query($conn, $query);

// Check if any rows found
if (mysqli_num_rows($result) == 0) {
    echo "No data found for given filters.";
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
