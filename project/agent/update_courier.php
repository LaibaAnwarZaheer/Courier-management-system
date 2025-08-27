<?php
session_start();
include '../db.php';
include '../sms/sms_delivery.php'; 
include '../sms/sms_function.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'agent') {
    header("Location: ../login.php");
    exit();
}

$showPopup = false;
$popupMessage = "";

// Get courier ID from URL
$id = $_GET['id'];

// Fetch courier details
$sql = "SELECT * FROM courier WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

// Split weight into value and unit
$weight_parts = explode(' ', $row['weight']);
$weight_value = $weight_parts[0] ?? '';
$weight_unit = $weight_parts[1] ?? '';

// Update courier
if (isset($_POST['update'])) {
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
    $status = $_POST['status'];

    $updateSql = "UPDATE courier SET 
                    sender_name = '$sender_name',
                    sender_contact = '$sender_contact',
                    sender_city = '$sender_city',
                    receiver_name = '$receiver_name',
                    receiver_contact = '$receiver_contact',
                    receiver_city = '$receiver_city',
                    weight = '$weight',
                    price = '$price',
                    status = '$status'
                  WHERE id = $id";

    if (mysqli_query($conn, $updateSql)) {

        // Fresh status fetch karna after update
        $statusRes = mysqli_query($conn, "SELECT status, consignment_no FROM courier WHERE id = $id LIMIT 1");
        $statusRow = mysqli_fetch_assoc($statusRes);
        $current_status = $statusRow['status'];
        $consignment_no = $statusRow['consignment_no'];

        // Popup message base
        $popupMessage = "Courier details have been updated.\nCurrent status: $current_status.";

        // SMS message decide karna according to status
        $sms_text = "";
        switch (strtolower($current_status)) {
            case "pending":
                $sms_text = "Your shipment with Consignment No: $consignment_no is now Pending. We will update you soon.";
                break;
            case "in transit":
                $sms_text = "Good news! Your shipment $consignment_no is now In Transit.";
                break;
            case "delivered":
                $delivery_date = date("Y-m-d");
                $sms_text = "Your shipment $consignment_no has been Delivered on $delivery_date.";
                break;
            case "cancelled":
                $sms_text = "We regret to inform you that your shipment $consignment_no has been Cancelled.";
                break;
        }

        if (!empty($sms_text)) {
            $sms_result = sendSMS($receiver_contact, $sms_text);

            if ($sms_result) {
                $popupMessage .= "\nSMS sent to $receiver_contact.";
            } else {
                $popupMessage .= "\nFailed to send SMS.";
            }
        }

        $showPopup = true;

    } else {
        $popupMessage = "Failed to update: " . mysqli_error($conn);
        $showPopup = true;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Update Courier</title>
    <link rel="stylesheet" href="../css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .form-box {
            width: 36%;
            margin: 60px auto;
            padding: 30px;
            border: 1px solid #ccc;
            border-radius: 12px;
            background-color: #f4f4f4;
        }
        label { font-weight: bold; }
        input, select {
            width: 100%;
            padding: 10px;
            margin: 10px 0 20px;
            border-radius: 5px;
        }
        .btn {
            padding: 10px 25px;
            background: #28a745;
            color: #fff;
            text-decoration: none;
            border: none;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<?php if ($showPopup): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Updated Successfully!',
    html: `<?= nl2br(addslashes($popupMessage)) ?>`,
    showConfirmButton: true
}).then(() => {
    window.location.href = "view_courier.php";
});
</script>
<?php endif; ?>


<div class="form-box">
    <h1>Update Courier</h1>
    <form method="POST">
        <label>Consignment No:</label>
        <input type="text" name="consignment_no" value="<?= $row['consignment_no']; ?>" readonly>

        <label>Sender Name:</label>
        <input type="text" name="sender_name" value="<?= $row['sender_name']; ?>" required>

        <label>Sender Contact:</label>
        <input type="text" name="sender_contact" value="<?= $row['sender_contact']; ?>" required>

        <label>Sender City:</label>
        <input type="text" name="sender_city" value="<?= $row['sender_city']; ?>" required>

        <label>Receiver Name:</label>
        <input type="text" name="receiver_name" value="<?= $row['receiver_name']; ?>" required>

        <label>Receiver Contact:</label>
        <input type="text" name="receiver_contact" value="<?= $row['receiver_contact']; ?>" required>

        <label>Receiver City:</label>
        <input type="text" name="receiver_city" value="<?= $row['receiver_city']; ?>" required>

        <label>Weight:</label>
        <div style="display: flex; gap: 5px;">
            <input type="number" name="weight_value" value="<?= $weight_value; ?>" step="0.01" required>
            <select name="weight_unit" required>
                <option value="kg" <?= $weight_unit == 'kg' ? 'selected' : ''; ?>>kg</option>
                <option value="g" <?= $weight_unit == 'g' ? 'selected' : ''; ?>>g</option>
                <option value="lit" <?= $weight_unit == 'lit' ? 'selected' : ''; ?>>lit</option>
            </select>
        </div>

        <label>Price (Rs):</label>
        <input type="text" name="price" value="<?= $row['price']; ?>" required>

        <label>Status:</label>
        <select name="status" required>
            <option value="Pending" <?= $row['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
            <option value="In Transit" <?= $row['status'] == 'In Transit' ? 'selected' : '' ?>>In Transit</option>
            <option value="Delivered" <?= $row['status'] == 'Delivered' ? 'selected' : '' ?>>Delivered</option>
            <option value="Cancelled" <?= $row['status'] == 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
        </select>

        <button type="submit" name="update" class="btn">Update</button>
    </form>
</div>
</body>
</html>
