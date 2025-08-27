<?php
function sendDeliverySMS($phone, $consignment_no, $delivery_date) {
    global $conn;

    // Dummy API (tum apna real API yahan add kar sakti ho)
    // Example: file_get_contents("https://smsapi.com/send?to=$phone&msg=...");

    $message = "Your courier with Consignment No: $consignment_no has been delivered on $delivery_date. Thank you for using our service.";

    // Save SMS in history
    $sql = "INSERT INTO sms_history (phone_number, message, sent_at, status) 
            VALUES ('$phone', '$message', NOW(), 'SENT')";
    mysqli_query($conn, $sql);

    // Return dummy success
    return "OK";
}
?>
