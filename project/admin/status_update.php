<?php
session_start();
include '../db.php';
// include 'sms_function.php'; // Abhi SMS gateway use nahi kar rahe

if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['admin', 'agent'])) {
    header("Location: ../login.php");
    exit();
}


$courier_id = 11;
$new_status = 'Delivered';
$updated_by = 'admin';
$updated_at = date('Y-m-d H:i:s');

$sql = "INSERT INTO status_log (courier_id, status, updated_by, updated_at) VALUES ('$courier_id', '$new_status', '$updated_by', '$updated_at')";

if (mysqli_query($conn, $sql)) {
    echo "Insert successful!";
} else {
    echo "Insert failed: " . mysqli_error($conn);
}
?>

        <!DOCTYPE html>
        <html>
        <head>
            <title>Status Updated</title>
            <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        </head>
        <body>
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Status Updated!',
                text: 'Courier status has been updated successfully.',
                showConfirmButton: false,
                timer: 2000
            }).then(() => {
                return Swal.fire({
                    icon: 'info',
                    title: 'SMS Status',
                    text: <?php echo json_encode($smsResponse); ?>,
                    confirmButtonText: 'OK'
                });
            }).then(() => {
                window.location.href = "view_courier.php"; // Redirect back to courier list or dashboard
            });
        </script>
        </body>
        </html>
        <?php


?>

<form method="POST" action="status_update.php">
    <input type="hidden" name="courier_id" value="123"> <!-- dynamically fill this -->
    <select name="status" required>
        <option value="">-- Select Status --</option>
        <option value="Pending">Pending</option>
        <option value="In Transit">In Transit</option>
        <option value="Delivered">Delivered</option>
        <option value="Cancelled">Cancelled</option>
    </select>
    <button type="submit">Update Status</button>
</form>
